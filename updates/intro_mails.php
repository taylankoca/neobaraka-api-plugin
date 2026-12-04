<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class IntroMails extends Migration
{
    public function up()
    {
        if (Schema::hasTable('livstag_neobaraka_intro_mails')) {
            return;
        }

        Schema::create('livstag_neobaraka_intro_mails', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('email', 190)->unique();
            $table->string('status', 20)->default('queued')->index();
            $table->dateTime('send_at')->index();
            $table->dateTime('sent_at')->nullable();
            $table->string('error', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_intro_mails');
    }
}
