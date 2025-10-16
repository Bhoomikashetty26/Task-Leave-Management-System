<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $employeeId;
    public $password;

    public function __construct($name, $email, $employeeId, $password = null)
    {
        $this->name = $name;
        $this->email = $email;
        $this->employeeId = $employeeId;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Your Account Has Been Updated')
                    ->view('emails.user_updated');
    }
}
