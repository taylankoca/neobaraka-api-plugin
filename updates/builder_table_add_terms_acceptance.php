<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableAddTermsAcceptance extends Migration
{
    public function up()
    {
        Schema::table('livstag_neobaraka_users', function ($table) {
            $table->timestamp('terms_accepted_at')->nullable();
            $table->string('terms_version', 20)->nullable();
        });
    }

    public function down()
    {
        Schema::table('livstag_neobaraka_users', function ($table) {
            $table->dropColumn(['terms_accepted_at', 'terms_version']);
        });
    }
}
