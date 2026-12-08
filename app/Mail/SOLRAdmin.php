<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SOLRAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public $subject = "Vita Plus SOLR Index";
    public $title = "SOLR Index";
    public $starttime;
    public $filecount;
    public $interval;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($starttime, $filecount, $interval)
    {
        $this->starttime = $starttime;
        $this->filecount = $filecount;
        $this->interval = $interval;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.solrindex');
    }
}
