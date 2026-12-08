<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id')->default(0);
            $table->unsignedInteger('subcategory_id')->default(0);
            $table->unsignedInteger('tertiarycategory_id')->default(0);
            $table->string('title',200);
            $table->string('filename',200);
            $table->string('original_filename',200);
            $table->integer('downloaded')->default(0);
            $table->unsignedInteger('author_date');
            $table->string('author_email',100);
            $table->unsignedInteger('upload_date')->default(time());
            $table->string('keywords',150);
            $table->string('doc_type',25);
            $table->string('description',500);
            $table->smallInteger('expired')->default(0);
            $table->string('slug',350);
            $table->timestamps();
        });
        DB::update("ALTER TABLE documents AUTO_INCREMENT = 1;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documents');
    }
}
