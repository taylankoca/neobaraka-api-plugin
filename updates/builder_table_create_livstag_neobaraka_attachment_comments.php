<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaAttachmentComments extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_attachment_comments', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('attachment_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->text('content');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->index('attachment_id');
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_attachment_comments');
    }
}
