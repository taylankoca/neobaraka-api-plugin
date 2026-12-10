<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

/**
 * Permanent discard keeps the row: purged_at is set, never force-deleted.
 */
class PurgeKeep extends Migration
{
    public function up()
    {
        if (Schema::hasTable('livstag_neobaraka_entries')
            && !Schema::hasColumn('livstag_neobaraka_entries', 'purged_at')) {
            Schema::table('livstag_neobaraka_entries', function ($table) {
                $table->timestamp('purged_at')->nullable()->index();
            });
        }
        if (Schema::hasTable('livstag_neobaraka_profile_comments')
            && !Schema::hasColumn('livstag_neobaraka_profile_comments', 'purged_at')) {
            Schema::table('livstag_neobaraka_profile_comments', function ($table) {
                $table->timestamp('purged_at')->nullable()->index();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('livstag_neobaraka_entries')
            && Schema::hasColumn('livstag_neobaraka_entries', 'purged_at')) {
            Schema::table('livstag_neobaraka_entries', function ($table) {
                $table->dropColumn('purged_at');
            });
        }
        if (Schema::hasTable('livstag_neobaraka_profile_comments')
            && Schema::hasColumn('livstag_neobaraka_profile_comments', 'purged_at')) {
            Schema::table('livstag_neobaraka_profile_comments', function ($table) {
                $table->dropColumn('purged_at');
            });
        }
    }
}
