<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Book Publishing Inquiry</title>
</head>
<body style="margin:0;padding:24px;background-color:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
        <tr>
            <td style="background:linear-gradient(90deg,#002768,#9F0B07);padding:20px 24px;color:#ffffff;">
                <h2 style="margin:0;font-size:20px;font-weight:700;">New Book Publishing Inquiry (/chat)</h2>
                <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">Reply directly to this email to respond to {{ $contact->name }}.</p>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <h3 style="margin:0 0 12px;font-size:15px;color:#002768;text-transform:uppercase;letter-spacing:0.5px;">Contact Information</h3>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="border-collapse:collapse;margin-bottom:20px;font-size:14px;">
                    <tr>
                        <td style="width:140px;color:#64748b;font-weight:600;border-bottom:1px solid #f1f5f9;">Name:</td>
                        <td style="color:#0f172a;font-weight:600;border-bottom:1px solid #f1f5f9;">{{ $contact->name }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;border-bottom:1px solid #f1f5f9;">Email:</td>
                        <td style="border-bottom:1px solid #f1f5f9;">
                            <a href="mailto:{{ $contact->email }}" style="color:#002768;text-decoration:none;">{{ $contact->email }}</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;border-bottom:1px solid #f1f5f9;">Phone:</td>
                        <td style="border-bottom:1px solid #f1f5f9;">
                            <a href="tel:{{ $contact->phone }}" style="color:#002768;text-decoration:none;">{{ $contact->phone }}</a>
                        </td>
                    </tr>
                </table>

                <h3 style="margin:0 0 12px;font-size:15px;color:#002768;text-transform:uppercase;letter-spacing:0.5px;">Project Details</h3>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="border-collapse:collapse;background:#f8fafc;border-radius:8px;font-size:14px;margin-bottom:20px;">
                    <tr>
                        <td style="border-bottom:1px solid #e2e8f0;">
                            <div style="font-size:12px;color:#64748b;margin-bottom:2px;">1. Where are you currently with your book?</div>
                            <div style="font-weight:600;color:#0f172a;">{{ $answers['book_stage'] ?? 'Not specified' }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #e2e8f0;">
                            <div style="font-size:12px;color:#64748b;margin-bottom:2px;">2. What kind of book is it?</div>
                            <div style="font-weight:600;color:#0f172a;">{{ $answers['book_type'] ?? 'Not specified' }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="font-size:12px;color:#64748b;margin-bottom:4px;">3. What do you need help with?</div>
                            @php
                                $helpItems = is_array($answers['help_needed'] ?? null)
                                    ? $answers['help_needed']
                                    : (isset($answers['help_needed']) ? [$answers['help_needed']] : []);
                            @endphp
                            @if(count($helpItems) > 1)
                                <ul style="margin:4px 0 0;padding-left:18px;font-weight:600;color:#0f172a;">
                                    @foreach($helpItems as $item)
                                        <li style="margin-bottom:2px;">{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <div style="font-weight:600;color:#0f172a;">{{ $helpItems[0] ?? 'Not specified' }}</div>
                            @endif
                        </td>
                    </tr>
                </table>

                <h3 style="margin:0 0 8px;font-size:13px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Client Metadata</h3>
                <p style="margin:0;font-size:12px;color:#475569;line-height:1.6;">
                    <strong>IP:</strong> {{ $contact->ip_address }}<br>
                    <strong>Location:</strong> {{ $contact->city }} / {{ $contact->region }} / {{ $contact->country }} ({{ $contact->country_code }})<br>
                    <strong>Timezone:</strong> {{ $contact->timezone }} | <strong>ISP:</strong> {{ $contact->isp }}<br>
                    <strong>Received At:</strong> {{ $contact->created_at }}
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
