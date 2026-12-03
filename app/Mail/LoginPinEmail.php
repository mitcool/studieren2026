<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LoginPinEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $pin, public int $minutes)
    {
    }

    public function build()
    {
        return $this->subject('Your login verification code')
            ->view('email.login-pin')
            ->with(['pin' => $this->pin, 'minutes' => $this->minutes]);
    }
}
