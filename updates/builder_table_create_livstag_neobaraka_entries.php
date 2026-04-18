<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaEntries extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_entries', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('title_id')->unsigned();
            $table->integer('author_id')->unsigned();
            $table->text('content');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index('title_id');
            $table->index('author_id');
            $table->index(['title_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_entries');
    }
}
