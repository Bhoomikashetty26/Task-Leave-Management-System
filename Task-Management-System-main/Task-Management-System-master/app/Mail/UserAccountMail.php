<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserAccountMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name, $email, $password, $employeeId;

    public function __construct($name, $email, $password, $employeeId)
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->employeeId = $employeeId;
    }

    public function build()
    {
        return $this->subject('Your Account Details')
                    ->view('emails.user-account');
    }
}

