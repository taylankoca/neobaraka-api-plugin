<?php namespace Livstag\Neobaraka\Updates;

use Illuminate\Support\Facades\DB;
use October\Rain\Database\Updates\Migration;
use Livstag\Neobaraka\Classes\EntryText;
use Livstag\Neobaraka\Models\Entry;

class LowerEntryText extends Migration
{
    public function up()
    {
        $rows = DB::table('livstag_neobaraka_entries')->select('id', 'content')->get();
        foreach ($rows as $row) {
            $next = EntryText::lower((string) $row->content);
            if ($next !== (string) $row->content) {
                DB::table('livstag_neobaraka_entries')->where('id', $row->id)->update(['content' => $next]);
            }
        }

        $revisions = DB::table('system_revisions')
            ->where('revisionable_type', (new Entry)->getMorphClass())
            ->where('field', 'content')
            ->select('id', 'old_value', 'new_value')
            ->get();
        foreach ($revisions as $row) {
            $old = EntryText::lower((string) $row->old_value);
            $new = EntryText::lower((string) $row->new_value);
            if ($old !== (string) $row->old_value || $new !== (string) $row->new_value) {
                DB::table('system_revisions')->where('id', $row->id)->update([
                    'old_value' => $old,
                    'new_value' => $new,
                ]);
            }
        }
    }

    public function down()
    {
    }
}
