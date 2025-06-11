<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;

class TosSuspensionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $violatedTerms;

    public function __construct(User $user, $violatedTerms)
    {
        $this->user = $user;
        $this->violatedTerms = $violatedTerms;
    }

    public function build()
    {
        return $this->subject('Account Suspended: Terms of Service Violation')
            ->view('emails.tos_suspension');
    }
}
