<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateFavoritesTable extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_favorites', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('entry_id');
            $table->timestamp('created_at')->useCurrent();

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
