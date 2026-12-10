<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

/**
 * Votes and favorites for NeoProfile wall comments (entry parity).
 */
class ProfileCommentActions extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('livstag_neobaraka_profile_comment_votes')) {
            Schema::create('livstag_neobaraka_profile_comment_votes', function ($table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->integer('comment_id')->unsigned();
                $table->integer('user_id')->unsigned();
                $table->string('vote_type', 10);
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->timestamp('deleted_at')->nullable();

                $table->unique(['comment_id', 'user_id'], 'nb_pc_votes_unique');
                $table->index('comment_id', 'nb_pc_votes_comment');
                $table->index('user_id', 'nb_pc_votes_user');
                $table->index('vote_type', 'nb_pc_votes_type');
            });
        }

        if (!Schema::hasTable('livstag_neobaraka_profile_comment_favorites')) {
            Schema::create('livstag_neobaraka_profile_comment_favorites', function ($table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->integer('user_id')->unsigned();
                $table->integer('comment_id')->unsigned();
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->timestamp('deleted_at')->nullable();

                $table->unique(['user_id', 'comment_id'], 'nb_pc_fav_unique');
                $table->index('user_id', 'nb_pc_fav_user');
                $table->index('comment_id', 'nb_pc_fav_comment');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_profile_comment_votes');
        Schema::dropIfExists('livstag_neobaraka_profile_comment_favorites');
    }
}
