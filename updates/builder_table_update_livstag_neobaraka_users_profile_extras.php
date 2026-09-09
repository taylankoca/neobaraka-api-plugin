<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateLivstagNeobarakaUsersProfileExtras extends Migration
{
    public function up()
    {
        Schema::table('livstag_neobaraka_users', function($table)
        {
            $table->string('political_views', 100)->nullable();
            $table->string('favorite_music', 255)->nullable();
            $table->string('favorite_books', 255)->nullable();
            $table->string('favorite_movies', 255)->nullable();
        });
    }

    public function down()
    {
        Schema::table('livstag_neobaraka_users', function($table)
        {
            $table->dropColumn([
                'political_views',
                'favorite_music',
                'favorite_books',
                'favorite_movies',
            ]);
        });
    }
}
