<?php

use Illuminate\Database\Seeder;
use App\Document;
use App\DocumentPermission;

class DocumentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		$document=new Document;
		$document->category_id = 2;
		$document->subcategory_id = 8;
		$document->title = 'Test';
		$document->author_date = 1502030862;
		$document->filename = 'Lb6iwnUwxWcD3RGqH3S8lq62Zjaov2cldqxkBbGu.pdf';
		$document->original_filename = 'Test.pdf';
		$document->downloaded = 3;
		$document->author_email = 'dfrancis@sortismarketing.com';
		$document->upload_date = 1504476520;
		$document->keywords = ',,'; //$item['keywords'];
		$document->doc_type = 'PDF';
		$document->description = '';
		$document->save();
		
		$docperm = new DocumentPermission;
		$docperm->document_id = $document->id;
		$docperm->user_type = 'All';
		$docperm->save();
		
    }
}
