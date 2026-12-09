<?php namespace Livstag\Neobaraka\Models;

use Model;

class CourseProgress extends Model
{
    public $table = 'livstag_neobaraka_course_progress';

    public $belongsTo = [
        'user' => [User::class, 'key' => 'user_id'],
    ];

    public function answeredIds()
    {
        $raw = trim((string) $this->answered);
        if ($raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        $ids = [];
        foreach ($decoded as $id) {
            $id = trim((string) $id);
            if ($id !== '') {
                $ids[$id] = true;
            }
        }
        return array_keys($ids);
    }

    public function setAnsweredIds(array $ids)
    {
        $clean = [];
        foreach ($ids as $id) {
            $id = trim((string) $id);
            if ($id !== '') {
                $clean[$id] = true;
            }
        }
        $this->answered = json_encode(array_keys($clean));
    }
}
