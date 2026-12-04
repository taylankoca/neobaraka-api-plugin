<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class ChannelLines extends Migration
{
    public function up()
    {
        if (Schema::hasTable('livstag_neobaraka_channel_lines')) {
            return;
        }

        Schema::create('livstag_neobaraka_channel_lines', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('channel', 32)->index();
            $table->unsignedInteger('user_id')->index();
            $table->string('kind', 16)->default('say');
            $table->string('content', 500);
            $table->dateTime('created_at')->index();
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_channel_lines');
    }
}
