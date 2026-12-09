<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class Neocourse extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('livstag_neobaraka_course_progress')) {
            Schema::create('livstag_neobaraka_course_progress', function ($table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->unsignedInteger('user_id')->index();
                $table->string('lesson_id', 80)->index();
                $table->unsignedInteger('xp')->default(0);
                $table->unsignedInteger('correct_count')->default(0);
                $table->unsignedInteger('attempt_count')->default(0);
                $table->text('answered')->nullable();
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->unique(['user_id', 'lesson_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_course_progress');
    }
}
