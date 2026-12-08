<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Document;

class ExpireDocuments extends Command
{
    protected $documentFactory;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark documents as expired after one year';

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
        
        $documentFactory->expireDocuments();
        $users = $documentFactory->usersWithExpiredDocuments();
        $users->each(function($item,$key) use ($documentFactory) {
            $documentFactory->sendExpiredMail($item);
        });
        $documentFactory->sendExpiredAdminMail($users);
        //dd($users);
        print $users->count()." user email sent.\n";
    }
}
