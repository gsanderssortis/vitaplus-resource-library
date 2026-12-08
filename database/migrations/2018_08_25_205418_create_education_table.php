<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEducationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('education', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id')->default(0);
            $table->unsignedInteger('subcategory_id')->default(0);
            $table->string('title',200);
            $table->string('embed',500);
            $table->string('description',2000)->default('');
            $table->string('author_email',100);
            $table->unsignedInteger('author_date')->default(time());
            $table->unsignedInteger('viewed')->default(0);
            $table->string('keywords',200)->default('');
            $table->string('section',20);
            $table->string('slug',150)->default('');
            $table->timestamps();
        });
        DB::update("ALTER TABLE education AUTO_INCREMENT = 300000;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('education');
    }
}
