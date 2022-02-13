<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;

class RecoverPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var string
     */
    private $token;

    /**
     * @var string
     */
    public $first_name;

    /**
     * @var string
     */
    public $subject;

    /**
     * RecoverPasswordMail constructor.
     *
     * @param string $token
     * @param string $first_name
     *
     * @return void
     */
    public function __construct(string $token, string $first_name)
    {
        $this->token = $token;
        $this->first_name = $first_name;
        $this->subject = 'Reset your password.';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $url_token = Config::get('frontend.web.url') . '/reset-password?token=' . $this->token;
        $data = [
            'preview_text' => 'We\'ve got you covered.',
            'first_name' => $this->first_name,
            'headline' => config('app.name') . ' to the rescue!',
            'body' => 'Click this <a style="color: #2B5E8E" href="' . $url_token . '">link</a> to reset your password.',
            'cta_url' => $url_token,
            'cta_url_text' => \Illuminate\Support\Str::limit($url_token, 100),
        ];

        return $this->subject($this->subject)->view('emails.notification', ['data' => $data]);
    }
}
