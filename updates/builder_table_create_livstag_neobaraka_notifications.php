<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaNotifications extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_notifications', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->integer('actor_id')->unsigned()->nullable();
            $table->string('type', 50);
            $table->integer('reference_id')->unsigned()->nullable();
            $table->text('content')->nullable();
            $table->boolean('is_read')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index('user_id');
            $table->index('type');
            $table->index(['user_id', 'is_read']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_notifications');
    }
}
