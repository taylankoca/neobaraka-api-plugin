<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;
use Illuminate\Support\Facades\DB;

class BuilderTableAddEmailVerification extends Migration
{
    public function up()
    {
        Schema::table('livstag_neobaraka_users', function ($table) {
            $table->timestamp('email_verified_at')->nullable();
        });

        DB::table('livstag_neobaraka_users')->whereNull('email_verified_at')->update([
            'email_verified_at' => DB::raw('COALESCE(created_at, NOW())'),
        ]);

        Schema::create('livstag_neobaraka_email_tokens', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->unsignedInteger('user_id');
            $table->string('type', 20);
            $table->string('token_hash', 64);
            $table->timestamp('expires_at');
            $table->timestamp('created_at')->nullable();
            $table->index(['token_hash', 'type']);
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_email_tokens');
        Schema::table('livstag_neobaraka_users', function ($table) {
            $table->dropColumn('email_verified_at');
        });
    }
}
