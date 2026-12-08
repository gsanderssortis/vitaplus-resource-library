<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateImportEducationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_educations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('old_id');
            $table->unsignedInteger('new_id');
            $table->string('category',75);
            $table->string('subcategory',75);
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
        Schema::dropIfExists('import_education');
    }
}
