<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AccountApproval extends Mailable
{
    use Queueable, SerializesModels;

    public $subject = "Account Approved";
    public $title = "Account Approved";
    public $link;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->link = url('/login');
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.accountapproved');
    }
}
