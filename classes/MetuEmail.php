<?php namespace Livstag\Neobaraka\Classes;

/**
 * ODTÜ öğrenci numaralı kutu (e123456) değil, ad.soyad@metu.edu.tr.
 */
class MetuEmail
{
    const DOMAIN = 'metu.edu.tr';

    public static function normalize($email)
    {
        return strtolower(trim((string) $email));
    }

    public static function isAllowed($email)
    {
        return self::reason($email) === null;
    }

    /**
     * @return string|null hata metni
     */
    public static function reason($email)
    {
        $email = self::normalize($email);
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Geçerli bir e-posta girin.';
        }

        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) {
            return 'Geçerli bir e-posta girin.';
        }

        list($local, $domain) = $parts;
        if ($domain !== self::DOMAIN) {
            return 'Kayıt yalnızca @metu.edu.tr adresiyle açık.';
        }

        if (preg_match('/^e\d{5,9}$/', $local)) {
            return 'Öğrenci numaralı kutu (e123456@metu.edu.tr) kabul edilmez. Ad.soyad adresini kullan.';
        }

        if (preg_match('/\d/', $local)) {
            return 'E-postada rakam olamaz. Ad.soyad@metu.edu.tr kullan.';
        }

        if (strpos($local, '.') === false) {
            return 'Ad.soyad biçiminde bir @metu.edu.tr adresi gir (ör. ali.yilmaz@metu.edu.tr).';
        }

        if (!preg_match('/^[a-z]{2,}(?:-[a-z]{2,})*(?:\.[a-z]{2,}(?:-[a-z]{2,})*)+$/', $local)) {
            return 'Ad.soyad@metu.edu.tr biçiminde, yalnızca harf ve nokta kullan.';
        }

        return null;
    }
}
