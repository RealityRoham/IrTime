<?php

declare(strict_types=1);

namespace RohaM\IrTime\utils;

use DateTime;
use Exception;

final class JalaliConverter {

        private const G_DAYS_IN_MONTH = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

        private const J_DAYS_IN_MONTH = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        public const MONTH_NAMES_FA = [
                "فروردین", "اردیبهشت", "خرداد", "تیر", "مرداد", "شهریور",
                "مهر", "آبان", "آذر", "دی", "بهمن", "اسفند",
        ];

        public const MONTH_NAMES_EN = [
                "Farvardin", "Ordibehesht", "Khordad", "Tir", "Mordad", "Shahrivar",
                "Mehr", "Aban", "Azar", "Dey", "Bahman", "Esfand",
        ];

        public const DAY_NAMES_FA = [
                1 => "دوشنبه", 2 => "سه‌شنبه", 3 => "چهارشنبه", 4 => "پنج‌شنبه",
                5 => "جمعه", 6 => "شنبه", 7 => "یکشنبه",
        ];

        public const DAY_NAMES_EN = [
                1 => "Monday", 2 => "Tuesday", 3 => "Wednesday", 4 => "Thursday",
                5 => "Friday", 6 => "Saturday", 7 => "Sunday",
        ];

        private function __construct() {
        }

        public static function tehranNow(): DateTime {
                try {
                        return new DateTime("now", new DateTimeZone("Asia/Tehran"));
                } catch (Exception) {
                        return new DateTime();
                }
        }

        public static function gregorianToJalali(int $gy, int $gm, int $gd): array {
                $gy -= 1600;
                $gm--;
                $gd--;

                $gDayNo = 365 * $gy + intdiv($gy + 3, 4) - intdiv($gy + 99, 100) + intdiv($gy + 399, 400);

                for ($i = 0; $i < $gm; ++$i) {
                        $gDayNo += self::G_DAYS_IN_MONTH[$i];
                }

                if ($gm > 1 && (($gy % 4 === 0 && $gy % 100 !== 0) || $gy % 400 === 0)) {
                        ++$gDayNo;
                }

                $gDayNo += $gd;
                $jDayNo = $gDayNo - 79;
                $jNp = intdiv($jDayNo, 12053);
                $jDayNo %= 12053;

                $jy = 979 + 33 * $jNp + 4 * intdiv($jDayNo, 1461);
                $jDayNo %= 1461;

                if ($jDayNo >= 366) {
                        $jy += intdiv($jDayNo - 1, 365);
                        $jDayNo = ($jDayNo - 1) % 365;
                }

                for ($i = 0; $i < 11 && $jDayNo >= self::J_DAYS_IN_MONTH[$i]; ++$i) {
                        $jDayNo -= self::J_DAYS_IN_MONTH[$i];
                }

                return ["year" => $jy, "month" => $i + 1, "day" => $jDayNo + 1];
        }

        public static function currentJalali(): array {
                $now = self::tehranNow();
                return self::gregorianToJalali((int) $now->format("Y"), (int) $now->format("n"), (int) $now->format("j"));
        }

        public static function formattedDate(string $separator = "/"): string {
                $j = self::currentJalali();
                return $j["year"] . $separator
                        . str_pad((string) $j["month"], 2, "0", STR_PAD_LEFT) . $separator
                        . str_pad((string) $j["day"], 2, "0", STR_PAD_LEFT);
        }

        public static function formattedDateTime(string $separator = "/"): string {
                return self::formattedDate($separator) . " - " . self::tehranNow()->format("H:i:s");
        }

        public static function monthNameFa(int $month): string {
                return self::MONTH_NAMES_FA[$month - 1] ?? "نامشخص";
        }

        public static function monthNameEn(int $month): string {
                return self::MONTH_NAMES_EN[$month - 1] ?? "Unknown";
        }

        public static function dayNameFa(int $isoDay): string {
                return self::DAY_NAMES_FA[$isoDay] ?? "نامشخص";
        }

        public static function dayNameEn(int $isoDay): string {
                return self::DAY_NAMES_EN[$isoDay] ?? "Unknown";
        }

        public static function timestampToJalali(int $timestamp): array {
                $dt = self::tehranNow()->setTimestamp($timestamp);
                return self::gregorianToJalali((int) $dt->format("Y"), (int) $dt->format("n"), (int) $dt->format("j"));
        }
}
