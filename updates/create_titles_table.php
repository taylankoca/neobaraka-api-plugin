<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateTitlesTable extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_titles', function ($table) {
            $table->bigIncrements('id');
            $table->string('title', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->unsignedBigInteger('created_by');
            $table->timestamp('created_at')->useCurrent();

            $table->index('title');
            $table->index('slug');
            $table->index('created_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_titles');
    }
}
