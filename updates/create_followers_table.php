<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateFollowersTable extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_followers', function ($table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('follower_id');
            $table->unsignedBigInteger('followed_id');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['follower_id', 'followed_id']);
            $table->index('follower_id');
            $table->index('followed_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_followers');
    }
}
