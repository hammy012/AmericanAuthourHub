<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ChatLeadSubmitted;
use App\Mail\ContactFormSubmitted;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'service' => 'nullable|string|max:150',
            'message' => 'nullable|string',
            'policy_check' => 'required|in:on,1,true',
            'terms_policy' => 'required|in:on,1,true',
        ]);

        // normalize booleans
        $data['policy_check'] = $request->has('policy_check');
        $data['terms_policy'] = $request->has('terms_policy');

        // client info
        $ip = $request->ip(); // behind proxies? configure trusted proxies if needed
        $ua = $request->userAgent();

        // default geo fields
        $geo = [];

        try {
            // ip-api.com example (free). Replace with paid API for heavy use.
            $ipForLookup = $ip;
            // handle local dev IPs
            if (in_array($ipForLookup, ['127.0.0.1', '::1'])) {
                $ipForLookup = null;
            }
            if ($ipForLookup) {
                $resp = Http::get("http://ip-api.com/json/{$ipForLookup}?fields=status,country,countryCode,regionName,city,lat,lon,timezone,isp,query");
                if ($resp->ok() && data_get($resp->json(), 'status') === 'success') {
                    $geo = $resp->json();
                }
            }
        } catch (\Exception $e) {
            // ignore geo errors (optionally log)
        }

        $contact = Contact::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'service' => $data['service'] ?? null,
            'message' => $data['message'] ?? null,
            'policy_check' => $data['policy_check'],
            'terms_policy' => $data['terms_policy'],
            'ip_address' => $ip,
            'user_agent' => $ua,
            'city' => $geo['city'] ?? null,
            'region' => $geo['regionName'] ?? null,
            'country' => $geo['country'] ?? null,
            'country_code' => $geo['countryCode'] ?? null,
            'timezone' => $geo['timezone'] ?? null,
            'lat' => $geo['lat'] ?? null,
            'lon' => $geo['lon'] ?? null,
            'isp' => $geo['isp'] ?? null,
        ]);

        // send email to info@americanauthorhub.com
        try {
            Mail::to('info@americanauthorhub.com')
                ->send(new ContactFormSubmitted($contact));
        } catch (\Exception $e) {
            // mail failure shouldn't break form : optionally log error
            // \Log::error('Contact mail error: '.$e->getMessage());
        }

        return back()->with('success', 'Thank you! Your message was sent successfully. Our team will contact you soon via email or phone.');
    }
    
    
    // QUICK
    public function quickStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'message' => 'nullable|string',
        ]);

        // quick widget doesn't have checkboxes — keep false or change if needed
        $data['policy_check'] = false;
        $data['terms_policy'] = false;

        $ip = $request->ip();
        $ua = $request->userAgent();
        $geo = $this->lookupGeo($ip);

        $contact = Contact::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'] ?? null,
            'policy_check' => $data['policy_check'],
            'terms_policy' => $data['terms_policy'],
            'ip_address' => $ip,
            'user_agent' => $ua,
            'city' => $geo['city'] ?? null,
            'region' => $geo['regionName'] ?? null,
            'country' => $geo['country'] ?? null,
            'country_code' => $geo['countryCode'] ?? null,
            'timezone' => $geo['timezone'] ?? null,
            'lat' => $geo['lat'] ?? null,
            'lon' => $geo['lon'] ?? null,
            'isp' => $geo['isp'] ?? null,
        ]);

        try {
            Mail::to('info@americanauthorhub.com')->send(new ContactFormSubmitted($contact));
        } catch (\Exception $e) {
            // \Log::error('Quick contact mail error: '.$e->getMessage());
        }

        $message = 'Thank you! Your message was sent successfully. Our team will contact you soon via email or phone.';

        return response()->json([
            'success' => true,
            'message' => $message,
            'contact' => $contact,
        ], 200);
    }

    /**
     * Handle /chat interactive publishing questionnaire submission.
     */
    public function chatStore(Request $request)
    {
        $data = $request->validate([
            'book_stage' => 'required|string|max:255',
            'book_type' => 'required|string|max:255',
            'help_needed' => 'required|array|min:1',
            'help_needed.*' => 'required|string|max:255',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
        ]);

        $ip = $request->ip();
        $ua = $request->userAgent();
        $geo = $this->lookupGeo($ip);

        $fullName = trim($data['first_name'] . ' ' . $data['last_name']);
        $helpList = array_values(array_unique($data['help_needed']));
        $helpSummary = implode(', ', $helpList);

        $formattedMessage = implode("\n", [
            '1. Book Stage: ' . $data['book_stage'],
            '2. Book Type: ' . $data['book_type'],
            '3. Help Needed: ' . $helpSummary,
        ]);

        $contact = Contact::create([
            'name' => $fullName,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'service' => \Illuminate\Support\Str::limit($helpSummary, 150),
            'message' => $formattedMessage,
            'policy_check' => true,
            'terms_policy' => true,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'city' => $geo['city'] ?? null,
            'region' => $geo['regionName'] ?? null,
            'country' => $geo['country'] ?? null,
            'country_code' => $geo['countryCode'] ?? null,
            'timezone' => $geo['timezone'] ?? null,
            'lat' => $geo['lat'] ?? null,
            'lon' => $geo['lon'] ?? null,
            'isp' => $geo['isp'] ?? null,
        ]);

        try {
            Mail::to('info@americanauthorhub.com')->send(new ChatLeadSubmitted($contact, [
                'book_stage' => $data['book_stage'],
                'book_type' => $data['book_type'],
                'help_needed' => $helpList,
            ]));
        } catch (\Exception $e) {
            Log::error('Chat lead mail error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'headline' => 'Thank You! We’re Excited to Hear About Your Book',
            'message' => 'Our publishing team will contact you to discuss your project, available services, and pricing.',
        ], 200);
    }

    /**
     * Handle /self-publishing two-step landing page lead form submission.
     */
    public function selfPublishingStore(Request $request)
    {
        $data = $request->validate([
            'stage' => 'required|string|max:120',
            'services' => 'required|array|min:1',
            'services.*' => 'required|string|max:150',
            'budget_readiness' => 'required|string|max:150',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'genre' => 'nullable|string|max:150',
            'privacy_consent' => 'required|accepted',
        ], [
            'stage.required' => 'Please select your current publishing stage.',
            'services.required' => 'Please select at least one service you are interested in.',
            'budget_readiness.required' => 'Please let us know about your investment readiness.',
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter a valid email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'privacy_consent.required' => 'Please agree to be contacted regarding your publishing plan.',
            'privacy_consent.accepted' => 'Please agree to be contacted regarding your publishing plan.',
        ]);

        $ip = $request->ip();
        $ua = $request->userAgent();
        $geo = $this->lookupGeo($ip);

        $servicesList = array_values(array_unique($data['services']));
        $servicesSummary = implode(', ', $servicesList);
        $genreValue = !empty($data['genre']) ? trim($data['genre']) : 'Not specified';

        $formattedMessage = implode("\n", [
            'Source: /self-publishing Landing Page',
            '1. Publishing Stage: ' . $data['stage'],
            '2. Services Interested In: ' . $servicesSummary,
            '3. Budget Readiness: ' . $data['budget_readiness'],
            '4. Book Genre / Topic: ' . $genreValue,
        ]);

        $contact = Contact::create([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'phone' => trim($data['phone']),
            'service' => \Illuminate\Support\Str::limit($servicesSummary, 150),
            'message' => $formattedMessage,
            'policy_check' => true,
            'terms_policy' => true,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'city' => $geo['city'] ?? null,
            'region' => $geo['regionName'] ?? null,
            'country' => $geo['country'] ?? null,
            'country_code' => $geo['countryCode'] ?? null,
            'timezone' => $geo['timezone'] ?? null,
            'lat' => $geo['lat'] ?? null,
            'lon' => $geo['lon'] ?? null,
            'isp' => $geo['isp'] ?? null,
        ]);

        try {
            Mail::to('info@americanauthorhub.com')->send(new ChatLeadSubmitted($contact, [
                'book_stage' => $data['stage'],
                'book_type' => $genreValue . ' | Budget: ' . $data['budget_readiness'],
                'help_needed' => $servicesList,
            ]));
        } catch (\Exception $e) {
            Log::error('Self-publishing lead mail error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'headline' => 'Your Personalized Publishing Plan Request Is Received!',
            'message' => 'Thank you, ' . trim($data['name']) . '. A dedicated publishing specialist will review your goals and reach out with recommended services and a customized quotation.',
        ], 200);
    }

    /**
     * Helper: geo lookup using ip-api.com (move to service if you like)
     */
    protected function lookupGeo($ip)
    {
        $geo = [];

        try {
            $ipForLookup = $ip;
            if (in_array($ipForLookup, ['127.0.0.1', '::1'])) {
                $ipForLookup = null;
            }
            if ($ipForLookup) {
                $resp = Http::get("http://ip-api.com/json/{$ipForLookup}?fields=status,country,countryCode,regionName,city,lat,lon,timezone,isp,query");
                if ($resp->ok() && data_get($resp->json(), 'status') === 'success') {
                    $geo = $resp->json();
                }
            }
        } catch (\Exception $e) {
            // ignore or log
        }

        return $geo;
    }
}
