<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class ActivityLogs extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_activity_logs', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->unsignedInteger('user_id')->index();
            $table->string('summary', 255);
            $table->dateTime('created_at')->index();
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_activity_logs');
    }
}
