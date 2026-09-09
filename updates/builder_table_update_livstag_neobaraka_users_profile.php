<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateLivstagNeobarakaUsersProfile extends Migration
{
    public function up()
    {
        Schema::table('livstag_neobaraka_users', function($table)
        {
            $table->string('relationship_status', 40)->nullable();
            $table->string('looking_for', 40)->nullable();
            $table->string('hometown', 100)->nullable();
            $table->string('dorm', 100)->nullable();
            $table->string('courses', 255)->nullable();
            $table->string('quote', 255)->nullable();
            $table->string('activities', 255)->nullable();
            $table->string('website', 255)->nullable();
        });
    }

    public function down()
    {
        Schema::table('livstag_neobaraka_users', function($table)
        {
            $table->dropColumn([
                'relationship_status',
                'looking_for',
                'hometown',
                'dorm',
                'courses',
                'quote',
                'activities',
                'website',
            ]);
        });
    }
}
