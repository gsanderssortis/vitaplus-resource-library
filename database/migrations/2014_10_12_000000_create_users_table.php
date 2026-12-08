<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_type',15)->index()->default('Employ');
            $table->string('fname',50)->default('');
            $table->string('lname',50)->default('');
            $table->string('email')->unique();
            $table->string('password',150);
            $table->string('company',150)->nullable()->default('');
            $table->smallInteger('approved')->index()->default(0);
            $table->smallInteger('validated')->index()->default(0);
            $table->string('answer1',200)->nullable()->default('');
            $table->string('answer2',200)->nullable()->default('');
            $table->integer('logins')->default(0);
            $table->unsignedInteger('notified_date')->nullable()->default(null);
            $table->unsignedInteger('login_date')->nullable()->default(null);
            $table->rememberToken();
            $table->timestamps();
        });
        DB::update("ALTER TABLE users AUTO_INCREMENT = 1;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
