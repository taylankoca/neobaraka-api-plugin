<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaPhotoViews extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_photo_views', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('photo_id')->unsigned();
            $table->integer('viewer_id')->unsigned();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->unique(['photo_id', 'viewer_id']);
            $table->index('photo_id');
            $table->index('viewer_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_photo_views');
    }
}
