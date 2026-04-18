<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaFavorites extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_favorites', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->integer('entry_id')->unsigned();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->unique(['user_id', 'entry_id']);
            $table->index('user_id');
            $table->index('entry_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_favorites');
    }
}
