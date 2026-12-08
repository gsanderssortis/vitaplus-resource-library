<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AdminDocumentEdit extends Mailable
{
    use Queueable, SerializesModels;
    public $link;
    public $users;
    public $edits;
    public $title = "Vita Plus Resource Library Document Edit Queue";
    public $subject = "Vita Plus Resource Library Document Edit Queue";

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($link,$users,$edits)
    {
        $this->link=$link;
        $this->users=$users;
        $this->edits=$edits;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.admindocumentedit');
    }
}
