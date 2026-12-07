<?php namespace Livstag\Neobaraka\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class ChatThreads extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('livstag_neobaraka_channel_lines', 'parent_id')) {
            Schema::table('livstag_neobaraka_channel_lines', function ($table) {
                $table->unsignedInteger('parent_id')->nullable()->index();
            });
        }

        if (!Schema::hasColumn('livstag_neobaraka_messages', 'parent_id')) {
            Schema::table('livstag_neobaraka_messages', function ($table) {
                $table->unsignedInteger('parent_id')->nullable()->index();
            });
        }

        if (!Schema::hasTable('livstag_neobaraka_chat_reactions')) {
            Schema::create('livstag_neobaraka_chat_reactions', function ($table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->string('kind', 8);
                $table->unsignedInteger('target_id');
                $table->unsignedInteger('user_id');
                $table->string('reaction', 16);
                $table->dateTime('created_at');
                $table->unique(['kind', 'target_id', 'user_id'], 'nb_chat_react_unique');
                $table->index(['kind', 'target_id'], 'nb_chat_react_target');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_chat_reactions');

        if (Schema::hasColumn('livstag_neobaraka_messages', 'parent_id')) {
            Schema::table('livstag_neobaraka_messages', function ($table) {
                $table->dropColumn('parent_id');
            });
        }
        if (Schema::hasColumn('livstag_neobaraka_channel_lines', 'parent_id')) {
            Schema::table('livstag_neobaraka_channel_lines', function ($table) {
                $table->dropColumn('parent_id');
            });
        }
    }
}
