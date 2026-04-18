<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaEntryVotes extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_entry_votes', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('entry_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->string('vote_type', 10);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->unique(['entry_id', 'user_id']);
            $table->index('entry_id');
            $table->index('user_id');
            $table->index('vote_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_entry_votes');
    }
}
