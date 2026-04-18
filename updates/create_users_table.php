<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('livstag_neobaraka_users', function ($table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->string('username', 50);
            $table->string('email', 255);
            $table->string('password_hash', 255);
            $table->string('full_name', 100)->nullable();
            $table->string('dept', 100)->nullable();
            $table->string('grad_year', 4)->nullable();
            $table->text('bio')->nullable();
            $table->string('role', 20)->default('yazar');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique('username');
            $table->unique('email');
            $table->index('role');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_users');
    }
}
