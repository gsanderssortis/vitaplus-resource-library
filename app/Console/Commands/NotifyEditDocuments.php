<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Document;

class NotifyEditDocuments extends Command
{
	protected $documentFactory;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents:notify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify administrator of queued documents for edit';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(\App\Http\Factories\DocumentFactory $documentFactory)
    {
        parent::__construct();
        $this->documentFactory = $documentFactory;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
	    $documentFactory = $this->documentFactory;
	    
	    $documentFactory->sendEditAdminMail();
	    print "email sent.\n";
    }
}
