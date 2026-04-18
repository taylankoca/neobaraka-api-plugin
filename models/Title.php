<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Sözlük başlığı (konu). Tüm entry'ler bir başlığa aittir.
 * Slug alanı, başlık adından otomatik türetilir (Türkçe karakter normalize edilir).
 */
class Title extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sluggable;

    public $table = 'livstag_neobaraka_titles';

    protected $fillable = ['title', 'slug', 'created_by'];

    protected $slugs = ['slug' => 'title'];

    public $rules = [
        'title' => 'required|min:2|max:100|unique:livstag_neobaraka_titles',
        'slug'  => 'required|max:120|unique:livstag_neobaraka_titles',
    ];

    public $belongsTo = [
        'creator' => [User::class, 'key' => 'created_by'],
    ];

    public $hasMany = [
        'entries' => [Entry::class, 'key' => 'title_id'],
    ];

    public function beforeValidate()
    {
        if ($this->exists) {
            $this->rules['title'] = 'required|min:2|max:100|unique:livstag_neobaraka_titles,title,' . $this->id;
            $this->rules['slug']  = 'required|max:120|unique:livstag_neobaraka_titles,slug,' . $this->id;
        }
    }

    public function getEntryCountAttribute()
    {
        return Entry::where('title_id', $this->id)->count();
    }

    public function entryCount()
    {
        return $this->getEntryCountAttribute();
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
