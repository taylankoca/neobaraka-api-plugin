<?php namespace Livstag\Neobaraka\Updates;

use Illuminate\Support\Facades\DB;
use October\Rain\Database\Updates\Migration;

class IntroMailDescription extends Migration
{
    public function up()
    {
        if (!\Schema::hasTable('system_mail_templates')) {
            return;
        }

        DB::table('system_mail_templates')
            ->where('code', 'livstag.neobaraka::mail.intro')
            ->where('is_custom', 0)
            ->update(['description' => 'Stand tanıtım mektubu']);
    }

    public function down()
    {
    }
}
