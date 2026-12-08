<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
//use App\Http\Factories\SolariumFactory;
use App\Document;
//use Solarium\Client;

class IndexFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents:index';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test SOLR and re-index documents if necessary';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }
    
    private function indexFile(Document $document) {
	    $solarium = new \App\Http\Factories\SolariumFactory(new \Solarium\Client);
		$indexed = $solarium->addDocument($document,'update/extract');
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle(\App\Http\Factories\SolariumFactory $solarium)
    {
	    try {
			if(!$solarium->testQuery()) {
				print "SOLR index is empty\n";
				\Storage::append('SOLR.log', date('m-d-Y G:i:s').": SOLR index is empty\n");
				\Mail::to('dfrancis@sortismarketing.com')->send(new \App\Mail\SOLRDown());
				\Mail::to('gsanders@sortismarketing.com')->send(new \App\Mail\SOLRDown());
	/*
				$starttime = new \DateTime("now");
				$next = Document::first();
				$count = 0;
				while(!empty($next) && !is_null($next) && $count < 10) {
					$this->indexFile($next);
					print "indexing ".$next->title."\n";
					sleep(1);
					$count++;
					$next = Document::where('id','>',$next->id)->first();
				}
				$endtime = new \DateTime("now");
				$diff = $starttime->diff($endtime);
				\Storage::append('SOLR.log', date('m-d-Y G:i:s').': '.$count." documents indexed in ".$diff->h." hours, ".$diff->i." minutes, ".$diff->s." seconds.\n");
				\Mail::to(config('dfrancis@sortismarketing.com'))->send(new \App\Mail\SOLRAadmin($starttime,$count,$diff));
				print date('m-d-Y G:i:s').': '.$count." documents indexed in ".$diff->h." hours, ".$diff->i." minutes, ".$diff->s." seconds.\n";
	*/
			} else {
				print "SOLR index is intact\n";

				$documents = Document::where('upload_date','>',strtotime('-5 minutes'))->where('upload_date','<',time())->get();
				if(!is_null($documents)) {
					if($documents->count()>0) {
						\Storage::append('SOLR.log', "Found ".$documents->count()." uploaded files for ".date('m-d-Y G:i:s',strtotime('-5 minutes')));
						foreach($documents as $document) {
							$indexed = $solarium->addDocument($document,'update/extract');
							//$this->indexFile($document);
							\Storage::append('SOLR.log', "index file on ".date('m-d-Y G:i:s').': '.$document->title);
							\Storage::append('SOLR.log', var_dump($indexed));
						}
					}
				}
			}
		} catch(\Exception $e) {
			print "SOLR is down\n";
			\Storage::append('SOLR.log', date('m-d-Y G:i:s').": SOLR is down\n");
			\Mail::to('dfrancis@sortismarketing.com')->send(new \App\Mail\SOLRDown());
			\Mail::to('gsanders@sortismarketing.com')->send(new \App\Mail\SOLRDown());
		}
    }
}
