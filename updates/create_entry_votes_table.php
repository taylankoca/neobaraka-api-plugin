<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateEntryVotesTable extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_entry_votes', function ($table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('entry_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('vote_type', ['up', 'down']);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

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
