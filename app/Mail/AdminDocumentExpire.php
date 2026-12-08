<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AdminDocumentExpire extends Mailable
{
    use Queueable, SerializesModels;
    public $link;
    public $users;
    public $title = "Vita Plus Resource Library Document Expiration";
    public $subject = "Vita Plus Resource Library Document Expiration";

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($link,$users)
    {
        $this->link=$link;
        $this->users=$users;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.admindocumentexpire');
    }
}
