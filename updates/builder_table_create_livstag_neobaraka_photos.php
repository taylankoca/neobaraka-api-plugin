<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaPhotos extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_photos', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->string('filename', 255);
            $table->string('mime', 80)->nullable();
            $table->string('caption', 255)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_photos');
    }
}
