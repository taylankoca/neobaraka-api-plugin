<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Sözlük başlığı (konu). Tüm entry'ler bir başlığa aittir.
 * Slug alanı, başlık adından otomatik türetilir.
 */
class Title extends Model
{
    public $table = 'livstag_neobaraka_titles';

    protected $fillable = ['title', 'slug', 'created_by'];

    public $timestamps = false;

    public $belongsTo = [
        'creator' => [User::class, 'key' => 'created_by'],
    ];

    public $hasMany = [
        'entries' => [Entry::class, 'key' => 'title_id'],
    ];

    public function entryCount()
    {
        return Entry::where('title_id', $this->id)->count();
    }

    public static function makeSlug($value)
    {
        $value = mb_strtolower(trim((string) $value), 'UTF-8');
        $trMap = [
            'ı' => 'i', 'İ' => 'i', 'ğ' => 'g', 'Ğ' => 'g',
            'ü' => 'u', 'Ü' => 'u', 'ş' => 's', 'Ş' => 's',
            'ö' => 'o', 'Ö' => 'o', 'ç' => 'c', 'Ç' => 'c',
        ];
        $value = strtr($value, $trMap);
        $value = preg_replace('/[^a-z0-9]+/i', '-', $value);
        $value = trim((string) $value, '-');
        return $value !== '' ? $value : (string) time();
    }
}
