<?php

namespace App\Helpers;

class HtmlCleaner
{
    







    public static function stripEmptyInlineTags(string $html): string
    {
        $tags = ['b', 'strong', 'i', 'em', 'u', 'span'];
        $whitespacePattern = '(?:\s|&nbsp;|&#160;|&#xa0;)*';

        foreach ($tags as $tag) {
            do {
                
                
                $html = preg_replace(
                    '/<' . $tag . '(?:\s[^>]*)?>' . $whitespacePattern . '<\/' . $tag . '>/i',
                    ' ',
                    $html,
                    -1,
                    $count
                );
            } while ($count > 0);
        }

        
        $html = preg_replace('/ {2,}/', ' ', $html);

        return $html;
    }
}
