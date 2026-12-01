<?php namespace Livstag\Neobaraka\Classes;

class EntryText
{
    public static function lower($value)
    {
        $value = (string) $value;
        $re = '/\\\\\[([\s\S]+?)\\\\\]|\$\$([\s\S]+?)\$\$|\\\\\(([\s\S]+?)\\\\\)|\$([^$\n]+?)\$|https?:\/\/[^\s<>"\'`\]]+/u';
        $out = '';
        $offset = 0;
        $matched = preg_match_all($re, $value, $matches, PREG_OFFSET_CAPTURE);
        if ($matched) {
            foreach ($matches[0] as $match) {
                $start = (int) $match[1];
                $piece = (string) $match[0];
                if ($start < $offset || $piece === '') {
                    continue;
                }
                $out .= self::turkish(substr($value, $offset, $start - $offset));
                $out .= $piece;
                $offset = $start + strlen($piece);
            }
        }
        $out .= self::turkish(substr($value, $offset));
        return $out;
    }

    public static function turkish($value)
    {
        $value = str_replace(array('İ', 'I'), array('i', 'ı'), (string) $value);
        return mb_strtolower($value, 'UTF-8');
    }
}
