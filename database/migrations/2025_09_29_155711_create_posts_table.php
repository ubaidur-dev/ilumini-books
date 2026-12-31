<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
	




	public function up()
	{
		Schema::create('posts', function(Blueprint $table) {
            $table->increments('id');

            $table->timestamps();
		});
	}

	




	public function down()
	{
		Schema::drop('posts');
	}
};
