<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateTitlesTable extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_titles', function ($table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->string('title', 100);
            $table->string('slug', 120);
            $table->unsignedBigInteger('created_by');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique('title');
            $table->unique('slug');
            $table->index('created_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_titles');
    }
}
