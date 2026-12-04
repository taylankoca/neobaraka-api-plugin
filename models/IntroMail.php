<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Classes\AppMail;

class IntroMail extends Model
{
    public $table = 'livstag_neobaraka_intro_mails';

    public static function queueFromText($raw)
    {
        $parts = preg_split('/[\s,;]+/u', strtolower(trim((string) $raw)));
        $added = 0;
        $skipped = 0;
        $bad = 0;
        $cursor = self::nextSlot();

        if (!is_array($parts)) {
            $parts = [];
        }

        foreach ($parts as $email) {
            $email = trim((string) $email, "<>\"' \t");
            if ($email === '') {
                continue;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
                $bad++;
                continue;
            }

            $existing = self::where('email', $email)->first();
            if ($existing && $existing->status !== 'failed') {
                $skipped++;
                continue;
            }

            if (!$existing) {
                $existing = new self();
                $existing->email = $email;
            }
            $existing->status = 'queued';
            $existing->send_at = $cursor->format('Y-m-d H:i:s');
            $existing->sent_at = null;
            $existing->error = null;
            $existing->save();
            $added++;
            $cursor = $cursor->modify('+' . random_int(20, 30) . ' minutes');
        }

        return ['added' => $added, 'skipped' => $skipped, 'bad' => $bad];
    }

    public static function sendDue()
    {
        $recent = self::where('status', 'sent')->orderBy('sent_at', 'desc')->first();
        if ($recent && $recent->sent_at) {
            $sentRaw = $recent->sent_at instanceof \DateTimeInterface
                ? $recent->sent_at->format('Y-m-d H:i:s')
                : (string) $recent->sent_at;
            $sentAt = new \DateTimeImmutable($sentRaw, new \DateTimeZone('UTC'));
            if ($sentAt->getTimestamp() > time() - (20 * 60)) {
                return;
            }
        }

        $row = self::where('status', 'queued')
            ->where('send_at', '<=', gmdate('Y-m-d H:i:s'))
            ->orderBy('send_at')
            ->first();
        if (!$row) {
            return;
        }

        try {
            AppMail::sendIntro($row->email);
            $row->status = 'sent';
            $row->sent_at = gmdate('Y-m-d H:i:s');
            $row->error = null;
            $row->save();
        } catch (\Throwable $e) {
            $row->status = 'failed';
            $row->error = mb_substr($e->getMessage(), 0, 250, 'UTF-8');
            $row->save();
        }
    }

    public function istanbul($value)
    {
        if (!$value) {
            return '';
        }
        $raw = $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i:s') : (string) $value;
        $dt = new \DateTimeImmutable($raw, new \DateTimeZone('UTC'));
        return $dt->setTimezone(new \DateTimeZone('Europe/Istanbul'))->format('d.m.Y H:i');
    }

    protected static function nextSlot()
    {
        $now = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
        $last = self::where('status', 'queued')->orderBy('send_at', 'desc')->first();
        $gap = '+' . random_int(20, 30) . ' minutes';
        if (!$last || !$last->send_at) {
            return $now->modify($gap);
        }
        $raw = $last->send_at instanceof \DateTimeInterface
            ? $last->send_at->format('Y-m-d H:i:s')
            : (string) $last->send_at;
        $lastAt = new \DateTimeImmutable($raw, new \DateTimeZone('UTC'));
        if ($lastAt < $now) {
            return $now->modify($gap);
        }
        return $lastAt->modify($gap);
    }
}
