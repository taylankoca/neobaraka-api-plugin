<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagNeobarakaTrafficLogs extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_traffic_logs', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->dateTime('started_at')->index();
            $table->dateTime('finished_at')->nullable();
            $table->string('source_ip', 45)->index();
            $table->unsignedSmallInteger('source_port')->nullable();
            $table->string('dest_ip', 45)->nullable();
            $table->unsignedSmallInteger('dest_port')->nullable();
            $table->string('method', 8);
            $table->string('path', 512);
            $table->string('service', 16);
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->unsignedInteger('bytes_in')->nullable();
            $table->unsignedInteger('bytes_out')->nullable();
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->char('row_hash', 64);
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_traffic_logs');
    }
}
