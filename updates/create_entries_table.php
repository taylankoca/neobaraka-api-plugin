<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateEntriesTable extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_entries', function ($table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('title_id');
            $table->unsignedBigInteger('author_id');
            $table->text('content');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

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
