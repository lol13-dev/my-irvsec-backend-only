<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public $formData;

    public function __construct($formData)
    {
        $this->formData = $formData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Membuat subjek email yang informatif
        $subject = 'Pesan Baru dari Formulir Kontak: ';
        if (!empty($this->formData['first_name']) && !empty($this->formData['last_name'])) {
            $subject .= $this->formData['first_name'] . ' ' . $this->formData['last_name'];
        } elseif (!empty($this->formData['email'])) {
            $subject .= $this->formData['email'];
        } else {
            $subject .= 'Anonim'; // Jika tidak ada nama atau email, gunakan 'Anonim'
        }

        return new Envelope(
            subject: $subject,
            // Mengatur 'Reply-To' email agar Anda bisa langsung membalas ke email pengirim formulir
            replyTo: $this->formData['email'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact', // Menunjuk ke view Blade 'resources/views/emails/contact.blade.php'
            with: [
                // Meneruskan data formulir sebagai variabel ke view email
                'firstName' => $this->formData['first_name'],
                'lastName' => $this->formData['last_name'],
                'email' => $this->formData['email'],
                'comments' => $this->formData['comments'],
                // Jika Anda punya 'subject' di form, tambahkan di sini juga:
                // 'subject' => $this->formData['subject'] ?? 'N/A',
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
