<?php

namespace App\Services;

class JsonTranslation
{
    /** @var array<string, array<string, string>> */
    protected static $maps = [];

    /** @var array<string, array{0: array<int, string>, 1: array<int, string>}> */
    protected static $replacers = [];

    public static function supportedLocales(): array
    {
        return ['en', 'am'];
    }

    /**
     * English source string => translation for the active (or given) locale.
     */
    public static function map(?string $locale = null): array
    {
        $locale = $locale ?: app()->getLocale();
        if (!isset(self::$maps[$locale])) {
            self::$maps[$locale] = self::buildMap($locale);
        }

        return self::$maps[$locale];
    }

    public static function translate(?string $text, ?string $locale = null): string
    {
        if ($text === null || $text === '') {
            return (string) $text;
        }

        $locale = $locale ?: app()->getLocale();
        if ($locale === 'en') {
            return $text;
        }

        $map = self::map($locale);
        $trim = trim($text);
        if ($trim !== '' && isset($map[$trim])) {
            return str_replace($trim, $map[$trim], $text);
        }

        return self::replacePhrases($text, $locale);
    }

    public static function translateHtml(string $html, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        if ($locale === 'en' || $html === '') {
            return $html;
        }

        $parts = preg_split(
            '/(<script\b[^>]*>.*?<\/script>|<style\b[^>]*>.*?<\/style>)/is',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        if ($parts === false) {
            return $html;
        }

        foreach ($parts as $index => $part) {
            if ($index % 2 === 1) {
                continue;
            }
            $parts[$index] = self::translateHtmlChunk($part, $locale);
        }

        $html = implode('', $parts);

        if ($locale === 'am') {
            if (preg_match('/<html\b[^>]*\blang=/i', $html)) {
                $html = preg_replace('/<html\b([^>]*?)\blang="[^"]*"/i', '<html$1lang="am"', $html, 1) ?? $html;
            } else {
                $html = preg_replace('/<html\b/i', '<html lang="am"', $html, 1) ?? $html;
            }
            if (!str_contains($html, 'vms-amharic-font')) {
                $font = '<style id="vms-amharic-font">@font-face{font-family:"Vms Ethiopic";src:url("/fonts/ebrima.ttf") format("truetype");font-display:swap;}html[lang="am"] body{font-family:"Vms Ethiopic","Ebrima","Nyala",sans-serif;}</style>';
                if (stripos($html, '</head>') !== false) {
                    $html = preg_replace('/<\/head>/i', $font . '</head>', $html, 1) ?? $html;
                }
            }
        }

        return $html;
    }

    /**
     * Write resources/lang/{locale}.json from message catalogs plus UI phrases.
     */
    public static function writeLanguageFiles(): void
    {
        $english = [];
        foreach (self::buildMap('en') as $source => $value) {
            $english[$source] = $source;
        }
        foreach (self::readJson('en') as $key => $value) {
            if (is_string($key) && is_string($value)) {
                $english[$key] = $value;
            }
        }

        $amharic = self::buildMap('am');

        self::putJson('en', $english);
        self::putJson('am', $amharic);
    }

    protected static function translateHtmlChunk(string $html, string $locale): string
    {
        $html = preg_replace_callback('/>([^<]+)</u', function ($matches) use ($locale) {
            $raw = $matches[1];
            if (trim($raw) === '' || !preg_match('/[A-Za-z]/', $raw)) {
                return $matches[0];
            }
            return '>' . self::translate($raw, $locale) . '<';
        }, $html) ?? $html;

        return preg_replace_callback(
            '/\b(placeholder|title|aria-label|alt|value)=([\'"])([^\'"]+)\2/u',
            function ($matches) use ($locale) {
                $translated = self::translate($matches[3], $locale);
                if ($translated === $matches[3]) {
                    return $matches[0];
                }
                return $matches[1] . '=' . $matches[2] . $translated . $matches[2];
            },
            $html
        ) ?? $html;
    }

    protected static function replacePhrases(string $text, string $locale): string
    {
        [$search, $replace] = self::replacer($locale);
        if ($search === []) {
            return $text;
        }

        return str_replace($search, $replace, $text);
    }

    protected static function replacer(string $locale): array
    {
        if (isset(self::$replacers[$locale])) {
            return self::$replacers[$locale];
        }

        $phrases = [];
        foreach (self::map($locale) as $source => $translated) {
            if (!is_string($source) || !str_contains($source, ' ') || mb_strlen($source) < 6) {
                continue;
            }
            if ($source === $translated) {
                continue;
            }
            $phrases[$source] = $translated;
        }

        uksort($phrases, function ($a, $b) {
            return mb_strlen($b) <=> mb_strlen($a);
        });

        self::$replacers[$locale] = [array_keys($phrases), array_values($phrases)];

        return self::$replacers[$locale];
    }

    protected static function buildMap(string $locale): array
    {
        $englishCatalog = self::readPhp('en');
        $localeCatalog = $locale === 'en' ? $englishCatalog : self::readPhp($locale);

        $map = [];
        foreach ($englishCatalog as $key => $english) {
            if (!is_string($english) || trim($english) === '') {
                continue;
            }
            $translated = $localeCatalog[$key] ?? null;
            if (!is_string($translated) || $translated === '') {
                continue;
            }
            $map[$english] = $translated;
        }

        $englishJson = self::readJson('en');
        $localeJson = self::readJson($locale);
        foreach ($localeJson as $key => $value) {
            if (!is_string($key) || !is_string($value) || $value === '') {
                continue;
            }
            $map[$key] = $value;
            if (isset($englishJson[$key]) && is_string($englishJson[$key]) && trim($englishJson[$key]) !== '') {
                $map[$englishJson[$key]] = $value;
            }
        }

        if ($locale !== 'en') {
            foreach (self::uiPhrases($locale) as $english => $translated) {
                $map[$english] = $translated;
            }
        }

        return $map;
    }

    protected static function readPhp(string $locale): array
    {
        $path = resource_path("lang/{$locale}/message.php");
        if (!is_file($path)) {
            return [];
        }

        $data = include $path;

        return is_array($data) ? $data : [];
    }

    protected static function readJson(string $locale): array
    {
        $path = resource_path("lang/{$locale}.json");
        if (!is_file($path)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) ? $data : [];
    }

    protected static function putJson(string $locale, array $data): void
    {
        ksort($data);
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        file_put_contents(resource_path("lang/{$locale}.json"), $json . PHP_EOL);
    }

    /**
     * Header, notification, and SMS strings that are hardcoded in views.
     */
    public static function uiPhrases(string $locale): array
    {
        $phrases = [
            'am' => [
                'Language' => 'ቋንቋ',
                'English' => 'እንግሊዝኛ',
                'Amharic' => 'አማርኛ',
                'EN - English' => 'EN - እንግሊዝኛ',
                'AM - Amharic' => 'AM - አማርኛ',
                'English (US)' => 'እንግሊዝኛ (US)',
                'አማርኛ (ET)' => 'አማርኛ (ET)',
                'Notifications' => 'ማሳወቂያዎች',
                'No new notifications' => 'አዲስ ማሳወቂያ የለም',
                'New Notification' => 'አዲስ ማሳወቂያ',
                'New Alert' => 'አዲስ ማንቂያ',
                'New Assignment' => 'አዲስ ምደባ',
                'Fuel Request' => 'የነዳጅ ጥያቄ',
                'View All' => 'ሁሉንም ይመልከቱ',
                'Search anything...' => 'ማንኛውንም ነገር ይፈልጉ...',
                'Search anything (tables, cards, stats)...' => 'በሰንጠረዥ፣ ካርድ እና ስታቲስቲክስ ይፈልጉ...',
                'Identity Settings' => 'የመለያ ቅንብሮች',
                'Super Admin' => 'ዋና አስተዳዳሪ',
                'Vehicle Manager' => 'የተሽከርካሪ አስተዳዳሪ',
                'Update your status' => 'ሁኔታዎን ያዘምኑ',
                'All notifications marked as read.' => 'ሁሉም ማሳወቂያዎች እንደተነበቡ ተመዝግበዋል።',
                'You have been assigned a new trip.' => 'አዲስ ጉዞ ተመድቦልዎታል።',
                'New Trip Assigned' => 'አዲስ ጉዞ ተመድቧል',
                'Your vehicle request has been approved.' => 'የተሽከርካሪ ጥያቄዎ ጸድቋል።',
                'Vehicle Assigned' => 'ተሽከርካሪ ተመድቧል',
                'Your request has been rejected.' => 'ጥያቄዎ ተቀባይነት አላገኘም።',
                'Your trip has been marked as completed.' => 'ጉዞዎ እንደተጠናቀቀ ተመዝግቧል።',
                'Resources assigned.' => 'መኪና እና አሽከርካሪ ተመድበዋል።',
                'was Rejected by Admin.' => 'በአስተዳዳሪው ተቀባይነት አላገኘም።',
                'was rejected by Admin.' => 'በአስተዳዳሪው ተቀባይነት አላገኘም።',
                'No reason provided' => 'ምክንያት አልተሰጠም',
                'Request submitted.' => 'ጥያቄው ተልኳል።',
                'Request rejected.' => 'ጥያቄው ተቀባይነት አላገኘም።',
                'Marked complete.' => 'እንደተጠናቀቀ ተመዝግቧል።',
                'System Notification' => 'የስርዓት ማሳወቂያ',
                'No active alerts' => 'ንቁ ማንቂያዎች የሉም',
                'Access Mainframe' => 'ሁሉንም ማሳወቂያዎች ይመልከቱ',
                'Refresh notifications' => 'ማሳወቂያዎችን ያድሱ',
            ],
        ];

        return $phrases[$locale] ?? [];
    }
}
