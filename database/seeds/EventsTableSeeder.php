<?php

use Illuminate\Database\Seeder;

use App\Event;
use App\AssociatedDocument;

class EventsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('events')->delete();
        $event = Event::create([
			'category_id' => 14,
			'subcategory_id' => 23,
        	'title' => 'Dairy Expo',
        	'event_date' => strtotime('+2 weeks',time())
        ]);
        
        $ad = AssociatedDocument::create([
	        'entity_id' => $event->id,
	        'entity_table' => 'events',
	        'document_id' => 1
        ]);
    }

}
