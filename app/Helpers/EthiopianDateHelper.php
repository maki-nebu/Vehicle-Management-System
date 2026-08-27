<?php

namespace App\Helpers;

use Carbon\Carbon;

class EthiopianDateHelper
{
    /**
     * Converts Gregorian date to Ethiopian date string.
     * 
     * @param string|Carbon $date
     * @param bool $includeTime
     * @return string
     */
    public static function toEthiopian($date, $includeTime = true)
    {
        if (!$date) return 'N/A';
        
        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        
        $year = $carbon->year;
        $month = $carbon->month;
        $day = $carbon->day;

        // Simple GC to EC conversion logic
        // Sep 11 (or 12) is the start of EC year
        
        $jdn = self::gregorianToJdn($year, $month, $day);
        $ethiopian = self::jdnToEthiopian($jdn);
        
        $result = "{$ethiopian['day']}/{$ethiopian['month']}/{$ethiopian['year']}";
        
        if ($includeTime) {
            $result .= " " . self::toEthiopianTime($carbon);
        }
        
        return $result;
    }

    /**
     * Converts Ethiopian date/time string to Gregorian Carbon instance.
     * Expects format: "DD/MM/YYYY HH:MM" where HH:MM is in Ethiopian time (6h diff)
     * 
     * @param string $ethiopianDateStr
     * @return Carbon|null
     */
    public static function toGregorian($ethiopianDateStr)
    {
        if (!$ethiopianDateStr) return null;

        try {
            // Split date and time
            $parts = explode(' ', $ethiopianDateStr);
            $dateParts = explode('/', $parts[0]);
            
            if (count($dateParts) !== 3) return null;
            
            $day = (int)$dateParts[0];
            $month = (int)$dateParts[1];
            $year = (int)$dateParts[2];
            
            $jdn = self::ethiopianToJdn($year, $month, $day);
            $gregorian = self::jdnToGregorian($jdn);
            
            $carbon = Carbon::create($gregorian['year'], $gregorian['month'], $gregorian['day'], 0, 0, 0);
            
            if (isset($parts[1])) {
                $timeParts = explode(':', $parts[1]);
                if (count($timeParts) >= 2) {
                    $ethioHour = (int)$timeParts[0];
                    $ethioMin = (int)$timeParts[1];
                    
                    // Convert Ethiopian time to Gregorian time
                    // Ethiopian day starts at 6:00 AM GC
                    // 0:00 Ethio = 6:00 GC
                    // 12:00 Ethio = 18:00 (6:00 PM) GC
                    $gregHour = ($ethioHour + 6) % 24;
                    
                    $carbon->setHour($gregHour);
                    $carbon->setMinute($ethioMin);
                }
            }
            
            return $carbon;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Converts Gregorian time to Ethiopian time string.
     * 
     * @param Carbon $carbon
     * @return string
     */
    public static function toEthiopianTime($carbon)
    {
        $hour = $carbon->hour;
        $minute = $carbon->minute;
        
        // Ethiopian 0:00 is GC 6:00 AM
        $ethioHour = ($hour - 6 + 24) % 24;
        
        return sprintf("%02d:%02d", $ethioHour, $minute);
    }

    // --- JDN Algorithms ---

    private static function gregorianToJdn($year, $month, $day)
    {
        return (int)((1461 * ($year + 4800 + (int)(($month - 14) / 12))) / 4) +
               (int)((367 * ($month - 2 - 12 * ((int)(($month - 14) / 12)))) / 12) -
               (int)((3 * ((int)(($year + 4900 + (int)(($month - 14) / 12)) / 100))) / 4) +
               $day - 32075;
    }

    private static function jdnToGregorian($jdn)
    {
        $l = $jdn + 68569;
        $n = (int)((4 * $l) / 146097);
        $l = $l - (int)((146097 * $n + 3) / 4);
        $i = (int)((4000 * ($l + 1)) / 1461001);
        $l = $l - (int)((1461 * $i) / 4) + 31;
        $j = (int)((80 * $l) / 2447);
        $day = $l - (int)((2447 * $j) / 80);
        $l = (int)($j / 11);
        $month = $j + 2 - (12 * $l);
        $year = 100 * ($n - 49) + $i + $l;
        
        return ['year' => $year, 'month' => $month, 'day' => $day];
    }

    private static function ethiopianToJdn($year, $month, $day)
    {
        $era = 1723856;
        return ($era + ($year - 1) * 365 + (int)($year / 4) + ($month - 1) * 30 + $day);
    }

    private static function jdnToEthiopian($jdn)
    {
        $era = 1723856;
        $r = ($jdn - $era) % 1461;
        $n = ($jdn - $era) % 365 + 365 * (int)($r / 1460);
        
        $year = 4 * (int)(($jdn - $era) / 1461) + (int)($r / 365) - (int)($r / 1460);
        $month = (int)($n / 30) + 1;
        $day = $n % 30 + 1;
        
        return ['year' => $year + 1, 'month' => $month, 'day' => $day];
    }
}
