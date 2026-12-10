<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class VerifyRemind extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('livstag_neobaraka_users')) {
            return;
        }
        if (!Schema::hasColumn('livstag_neobaraka_users', 'verify_reminded_at')) {
            Schema::table('livstag_neobaraka_users', function ($table) {
                $table->timestamp('verify_reminded_at')->nullable()->index();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('livstag_neobaraka_users')
            && Schema::hasColumn('livstag_neobaraka_users', 'verify_reminded_at')) {
            Schema::table('livstag_neobaraka_users', function ($table) {
                $table->dropColumn('verify_reminded_at');
            });
        }
    }
}
