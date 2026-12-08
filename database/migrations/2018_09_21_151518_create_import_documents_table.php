<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateImportDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('old_id');
            $table->unsignedInteger('new_id');
            $table->string('name',200);
            $table->string('category',75);
            $table->string('subcategory',75);
            $table->string('tertiarycategory',75);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('import_documents');
    }
}
