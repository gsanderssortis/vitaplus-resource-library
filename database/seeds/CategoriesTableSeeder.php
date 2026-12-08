<?php

use App\Category;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->delete();
        $cat = Category::create([
        	'name' => 'Spreadsheets & Calculators',
        	'section' => 'documents',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Technical Bulletins',
        	'section' => 'documents',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Brochures',
        	'section' => 'documents',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Published Articles',
        	'section' => 'documents',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Other Technical Documents',
        	'section' => 'documents',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Templates & Logos',
        	'section' => 'documents',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Staff Training Meetings',
        	'section' => 'documents',
        	'subcategory' => 0
        ]);
        
        $cat = Category::create([
        	'name' => 'Dairy',
        	'section' => 'documents',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Calves',
        	'section' => 'documents',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Beef',
        	'section' => 'documents',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Swine',
        	'section' => 'documents',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Forages',
        	'section' => 'documents',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Grain',
        	'section' => 'documents',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Specialty Dairy',
        	'section' => 'documents',
        	'subcategory' => 2
        ]);
        $cat = Category::create([
        	'name' => 'Dairy Base Mixes',
        	'section' => 'documents',
        	'subcategory' => 2
        ]);


        $cat = Category::create([
        	'name' => 'Dairy',
        	'section' => 'events',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Calves',
        	'section' => 'events',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Beef',
        	'section' => 'events',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Swine',
        	'section' => 'events',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Forages',
        	'section' => 'events',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Grain',
        	'section' => 'events',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Technical Bulletins',
        	'section' => 'events',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Brochures',
        	'section' => 'events',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Published Articles',
        	'section' => 'events',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Other Technical Documents',
        	'section' => 'events',
        	'subcategory' => 1
        ]);
        
        $cat = Category::create([
        	'name' => 'Dairy',
        	'section' => 'education',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Calves',
        	'section' => 'education',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Beef',
        	'section' => 'education',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Swine',
        	'section' => 'education',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Forages',
        	'section' => 'education',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Grain',
        	'section' => 'education',
        	'subcategory' => 0
        ]);
        $cat = Category::create([
        	'name' => 'Dairy Advantage Hour',
        	'section' => 'education',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Dairy Risk Management',
        	'section' => 'education',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Inoculant Applicators',
        	'section' => 'education',
        	'subcategory' => 1
        ]);
        $cat = Category::create([
        	'name' => 'Technology Tools &amp; Training',
        	'section' => 'education',
        	'subcategory' => 1
        ]);
        
        
        $cat = Category::create([
        	'name' => 'Dairy',
        	'section' => 'productmanual',
        	'subcategory' => 0
        ]);
	        $cat = Category::create([
	        	'name' => 'Dairy Base Mixes',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
	        $cat = Category::create([
	        	'name' => 'Dairy Calves and Heifers',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
	        $cat = Category::create([
	        	'name' => 'Dry Cow Products',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
	        $cat = Category::create([
	        	'name' => 'Milk Replacers	',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
	        $cat = Category::create([
	        	'name' => 'Specialty Dairy',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
        $cat = Category::create([
        	'name' => 'Swine',
        	'section' => 'productmanual',
        	'subcategory' => 0
        ]);
	        $cat = Category::create([
	        	'name' => 'Grow-Finish and Sow Premixes and Base Mixes',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
        $cat = Category::create([
        	'name' => 'Beef',
        	'section' => 'productmanual',
        	'subcategory' => 0
        ]);
	        $cat = Category::create([
	        	'name' => 'Beef Grazing',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
        $cat = Category::create([
        	'name' => 'Goats',
        	'section' => 'productmanual',
        	'subcategory' => 0
        ]);
	        $cat = Category::create([
	        	'name' => 'Goats',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
        $cat = Category::create([
        	'name' => 'Other',
        	'section' => 'productmanual',
        	'subcategory' => 0
        ]);
	        $cat = Category::create([
	        	'name' => 'Crop Preservatives',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
        $cat = Category::create([
        	'name' => 'Miscellaneous Species',
        	'section' => 'productmanual',
        	'subcategory' => 0
        ]);
	        $cat = Category::create([
	        	'name' => 'Miscellaneous Species',
	        	'section' => 'productmanual',
	        	'subcategory' => 1
	        ]);
        
    }
}
