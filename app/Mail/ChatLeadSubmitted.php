<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ChatLeadSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public Contact $contact;
    public array $answers;

    public function __construct(Contact $contact, array $answers)
    {
        $this->contact = $contact;
        $this->answers = $answers;
    }

    public function build()
    {
        $subject = 'New Book Publishing Inquiry: ' . $this->contact->name;
        if (!empty($this->answers['book_type'])) {
            $subject .= ' (' . $this->answers['book_type'] . ')';
        }

        $mail = $this->subject($subject)
            ->view('emails.chat_lead')
            ->with([
                'contact' => $this->contact,
                'answers' => $this->answers,
            ]);

        if (!empty($this->contact->email)) {
            $mail->replyTo($this->contact->email, $this->contact->name);
        }

        return $mail;
    }
}
