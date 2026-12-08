<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\DB;
use Livstag\Neobaraka\Models\Entry;
use Livstag\Neobaraka\Models\Notification;
use Livstag\Neobaraka\Models\Title;

class TitleMerge
{
    /**
     * Resolve a title by id, slug or display name.
     */
    public static function findTitle($raw)
    {
        $raw = ApiResponse::decodeLabel(trim((string) $raw));
        if ($raw === '') {
            return null;
        }

        if (ctype_digit($raw) && (int) $raw > 0) {
            $title = Title::find((int) $raw);
            if ($title) {
                return $title;
            }
        }

        $title = Title::where('slug', $raw)->first();
        if ($title) {
            return $title;
        }

        $hyphen = Title::makeSlug($raw);
        $title = Title::where('slug', $hyphen)->first();
        if ($title) {
            return $title;
        }

        $title = Title::where('title', $raw)->first();
        if ($title) {
            return $title;
        }

        $encoded = str_replace(' ', '%20', $raw);
        return Title::where('slug', $encoded)->orWhere('title', $encoded)->first();
    }

    /**
     * If the title has exactly one live entry and it is a sole (bkz: ...), return the target title.
     */
    public static function soleBkzTarget(Title $title)
    {
        $entries = Entry::where('title_id', (int) $title->id)->orderBy('id')->get();
        if ($entries->count() !== 1) {
            return null;
        }

        $content = trim((string) $entries->first()->content);
        if (!preg_match('/^\(bkz:\s*\*?([^)]+)\)$/iu', $content, $m)) {
            return null;
        }

        $name = trim((string) $m[1]);
        if ($name === '') {
            return null;
        }

        $target = self::findTitle($name);
        if (!$target || (int) $target->id === (int) $title->id) {
            return null;
        }

        return $target;
    }

    /**
     * Move all entries from $source into $target, leave a bkz stub on $source, notify authors.
     *
     * @return array{moved:int,notified:int,bkzEntryId:int,source:Title,target:Title}
     */
    public static function mergeInto(Title $source, Title $target, $actorId = null)
    {
        if ((int) $source->id === (int) $target->id) {
            throw new \InvalidArgumentException('Kaynak ve hedef baslik ayni olamaz.');
        }

        $sourceLabel = ApiResponse::decodeLabel($source->title);
        $targetLabel = ApiResponse::decodeLabel($target->title);

        $moved = 0;
        $authorIds = [];

        DB::transaction(function () use ($source, $target, $sourceLabel, $targetLabel, $actorId, &$moved, &$authorIds) {
            $entries = Entry::where('title_id', (int) $source->id)->orderBy('id')->get();
            $stubAuthor = (int) $source->created_by;
            foreach ($entries as $entry) {
                $uid = (int) $entry->author_id;
                if ($stubAuthor < 1 && $uid > 0) {
                    $stubAuthor = $uid;
                }
                if ($uid > 0 && !(int) $entry->is_anonymous) {
                    $authorIds[$uid] = true;
                }
                $entry->title_id = (int) $target->id;
                $entry->save();
                $moved++;
            }
            if ($stubAuthor < 1) {
                $stubAuthor = 1;
            }

            $bkz = new Entry();
            $bkz->title_id = (int) $source->id;
            $bkz->author_id = $stubAuthor;
            $bkz->is_anonymous = 0;
            $bkz->content = '(bkz: ' . $targetLabel . ')';
            $bkz->save();

            foreach (array_keys($authorIds) as $uid) {
                $n = new Notification();
                $n->user_id = (int) $uid;
                $n->actor_id = $actorId ? (int) $actorId : null;
                $n->type = 'entry_moved';
                $n->reference_id = (int) $target->id;
                $n->content = '"' . $sourceLabel . '" basligindaki entry\'n "' . $targetLabel . '" basligina tasindi.';
                $n->is_read = false;
                $n->save();
            }

            if ($actorId) {
                ActivityLog::note(
                    (int) $actorId,
                    '"' . $sourceLabel . '" -> "' . $targetLabel . '" baslik birlestirme (' . $moved . ' entry)'
                );
            }
        });

        $bkzEntry = Entry::where('title_id', (int) $source->id)->orderByDesc('id')->first();

        return [
            'moved'      => $moved,
            'notified'   => count($authorIds),
            'bkzEntryId' => $bkzEntry ? (int) $bkzEntry->id : 0,
            'source'     => $source->fresh(),
            'target'     => $target->fresh(),
        ];
    }
}
