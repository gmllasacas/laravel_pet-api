<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;

class AppointmentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var string
     */
    public $mail_data;

    /**
     * @var string
     */
    public $subject;

    /**
     * Create a new message instance.
     *
     * @param array $data
     * @return void
     */
    public function __construct(array $mail_data)
    {
        $this->mail_data = $mail_data;
        $this->subject = 'You\'re officially booked.';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $date = new \DateTime();
        $date->setTimezone(new \DateTimeZone($this->mail_data['timezone']));
        $date->setTimestamp($this->mail_data['start_at']);

        $data = [
            'preview_text' => 'See you soon!',
            'first_name' => $this->mail_data['first_name'],
            'headline' => 'You\'re all set.',
            'body' => 'We\'ll see <b>' . $this->mail_data['pet'] . '</b> and you at <b>' . $this->mail_data['location']
                . '</b> on <b>' . $date->format('m/d/Y')
                . '</b> at <b>' . $date->format('g:i a') . '</b>.',
            'cta_text' => 'Complete Your Pet Profile',
            'cta_url' => Config::get('frontend.web.url') . '/dashboard',
            'cta_url_text' => Config::get('frontend.web.url') . '/dashboard',
        ];

        return $this->subject($this->subject)->view('emails.notification', ['data' => $data]);
    }
}
