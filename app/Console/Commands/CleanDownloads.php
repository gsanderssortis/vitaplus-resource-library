<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanDownloads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'downloads:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete old download zip files';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {	
		$files = Storage::files('downloads');
		Storage::delete($files);
		
		echo sizeof($files)." files removed.\n";
    }
}
