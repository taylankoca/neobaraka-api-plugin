<?php namespace Livstag\Neobaraka\Updates;

use Illuminate\Support\Facades\DB;
use October\Rain\Database\Updates\Migration;

class MailFooter extends Migration
{
    public function up()
    {
        $from = '&copy; {{ "now"|date("Y") }} {{ appName }}. All rights reserved.';
        $to = 'NEOBARAKA 2026';
        $rows = DB::table('system_mail_layouts')->select('id', 'content_html')->get();
        foreach ($rows as $row) {
            $html = (string) $row->content_html;
            if (strpos($html, $from) === false) {
                continue;
            }
            DB::table('system_mail_layouts')->where('id', $row->id)->update([
                'content_html' => str_replace($from, $to, $html),
            ]);
        }
    }

    public function down()
    {
    }
}
