<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class EntryAnonymous extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('livstag_neobaraka_entries', 'is_anonymous')) {
            return;
        }

        Schema::table('livstag_neobaraka_entries', function ($table) {
            $table->boolean('is_anonymous')->default(0);
        });
    }

    public function down()
    {
        if (!Schema::hasColumn('livstag_neobaraka_entries', 'is_anonymous')) {
            return;
        }

        Schema::table('livstag_neobaraka_entries', function ($table) {
            $table->dropColumn('is_anonymous');
        });
    }
}
