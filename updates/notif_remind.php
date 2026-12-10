<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class NotifRemind extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('livstag_neobaraka_notifications')) {
            return;
        }
        if (!Schema::hasColumn('livstag_neobaraka_notifications', 'reminded_at')) {
            Schema::table('livstag_neobaraka_notifications', function ($table) {
                $table->timestamp('reminded_at')->nullable()->index();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('livstag_neobaraka_notifications')
            && Schema::hasColumn('livstag_neobaraka_notifications', 'reminded_at')) {
            Schema::table('livstag_neobaraka_notifications', function ($table) {
                $table->dropColumn('reminded_at');
            });
        }
    }
}
