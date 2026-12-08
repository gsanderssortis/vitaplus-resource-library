<?php

use Illuminate\Database\Seeder;

use App\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->delete();
        $user = User::create([
        	'user_type' => 'Admin',
        	'fname' => 'David',
        	'lname' => 'Francis',
        	'email' => 'dfrancis@sortismarketing.com',
        	'password' => bcrypt('password'),
        	'company' => 'Sortis',
        	'approved' => 1,
        	'validated' => 1,
        	'answer1' => '',
        	'answer2' => '',
        ]);
    }
}
