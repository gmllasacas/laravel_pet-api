<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var string
     */
    public $first_name;

    /**
     * @var string
     */
    public $subject;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(string $first_name)
    {
        $this->first_name = $first_name;
        $this->subject = 'Welcome to ' . config('app.name') . '. 🧡';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data = [
            'preview_text' => 'Seeing the vet just got way better.',
            'first_name' => $this->first_name,
            'headline' => 'Let\'s go!',
            'body' => 'Getting your pet the best possible care is easier with the ' . config('app.name') . ' app. Make sure you have notifications turned on to get helpful updates and reminders from your veterinary care team. We\'re looking forward to seeing your pet and you at one of our beautiful clinics or via telemedicine soon.',
            'cta_text' => 'Schedule an Appointment',
            'cta_url' => Config::get('frontend.web.url') . '/appointments',
            'cta_url_text' => Config::get('frontend.web.url') . '/appointments',
        ];

        return $this->subject($this->subject)->view('emails.notification', ['data' => $data]);
    }
}
