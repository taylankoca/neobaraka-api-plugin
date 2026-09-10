<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaEntryAttachments extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_entry_attachments', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('entry_id')->unsigned();
            $table->integer('author_id')->unsigned();
            $table->string('kind', 16);
            $table->string('filename', 255)->nullable();
            $table->string('mime', 80)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('caption', 255)->nullable();
            $table->integer('sort_order')->unsigned()->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->index('entry_id');
            $table->index('author_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_entry_attachments');
    }
}
