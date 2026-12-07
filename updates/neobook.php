<?php namespace Livstag\Neobaraka\Updates;

use DB;
use Schema;
use October\Rain\Database\Updates\Migration;

class Neobook extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('livstag_neobaraka_users', 'avatar_photo_id')) {
            Schema::table('livstag_neobaraka_users', function ($table) {
                $table->unsignedInteger('avatar_photo_id')->nullable();
            });

            // Everyone who already has photos keeps showing their latest one.
            $latest = DB::table('livstag_neobaraka_photos')
                ->whereNull('deleted_at')
                ->select('user_id', DB::raw('MAX(id) as photo_id'))
                ->groupBy('user_id')
                ->get();
            foreach ($latest as $row) {
                DB::table('livstag_neobaraka_users')
                    ->where('id', (int) $row->user_id)
                    ->update(['avatar_photo_id' => (int) $row->photo_id]);
            }
        }

        if (!Schema::hasTable('livstag_neobaraka_profile_comments')) {
            Schema::create('livstag_neobaraka_profile_comments', function ($table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->unsignedInteger('profile_id')->index();
                $table->unsignedInteger('author_id')->index();
                $table->text('content');
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->timestamp('deleted_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('livstag_neobaraka_profile_comments');

        if (Schema::hasColumn('livstag_neobaraka_users', 'avatar_photo_id')) {
            Schema::table('livstag_neobaraka_users', function ($table) {
                $table->dropColumn('avatar_photo_id');
            });
        }
    }
}
