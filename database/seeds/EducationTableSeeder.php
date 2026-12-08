<?php

use Illuminate\Database\Seeder;
use App\Education;
use App\AssociatedDocument;

class EducationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		$education=new Education;
		$education->section = 'webinars';
		$education->category_id = 24;
		$education->subcategory_id = 30;
		$education->title = '7.13.18 Vita Plus Dairy Advantage Hour Webinar';
		$education->embed = htmlspecialchars('<iframe width="560" height="315" src="https://www.youtube.com/embed/x04tRGiP2Ns?rel=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>');
		$education->description = '&lt;p&gt;7.13.18 Vita Plus Dairy Advantage Hour Webinar&lt;/p&gt;';
		$education->author_email = 'dfrancis@sortismarketing.com';
		$education->author_date = 1535259600;
		$education->save();
        $ad = AssociatedDocument::create([
	        'entity_id' => $education->id,
	        'entity_table' => 'education',
	        'document_id' => 1
        ]);

		$education=new Education;
		$education->section = 'videos';
		$education->category_id = 24;
		$education->subcategory_id = 31;
		$education->title = 'Test Video';
		$education->embed = '&lt;iframe width=&quot;560&quot; height=&quot;315&quot; src=&quot;https://www.youtube-nocookie.com/embed/NpEaa2P7qZI?rel=0&amp;amp;controls=0&amp;amp;showinfo=0&quot; frameborder=&quot;0&quot; allow=&quot;autoplay; encrypted-media&quot; allowfullscreen&gt;&lt;/iframe&gt;';
		$education->description = '&lt;p&gt;This is a description&lt;/p&gt;';
		$education->author_email = 'dfrancis@sortismarketing.com';
		$education->author_date = 1535259600;
		$education->save();
        $ad = AssociatedDocument::create([
	        'entity_id' => $education->id,
	        'entity_table' => 'education',
	        'document_id' => 1
        ]);
		
    }
}
