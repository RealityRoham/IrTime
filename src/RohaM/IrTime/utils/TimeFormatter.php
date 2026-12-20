<?php

declare(strict_types=1);

namespace RohaM\IrTime\utils;

final class TimeFormatter {

        public const COLOR_TITLE = "§6";
        public const COLOR_DATE = "§b";
        public const COLOR_TIME = "§a";
        public const COLOR_EXTRA = "§d";
        public const COLOR_VALUE = "§f";
        public const COLOR_MUTED = "§8";

        private const TIMEZONE = "Asia/Tehran";

        private function __construct() {
        }

        public static function timezoneLabel(): string {
                $now = JalaliConverter::tehranNow();
                $offset = $now->getTimezone()->getOffset($now) / 3600;
                $sign = $offset >= 0 ? "+" : "-";
                $hours = str_pad((string) (int) abs($offset), 2, "0", STR_PAD_LEFT);
                $minutes = str_pad((string) (int) round((abs($offset) - (int) abs($offset)) * 60), 2, "0", STR_PAD_LEFT);

                return self::TIMEZONE . " (UTC" . $sign . $hours . ":" . $minutes . ")";
        }

        public static function formContent(): string {
                $now = JalaliConverter::tehranNow();
                $j = JalaliConverter::currentJalali();
                $date = JalaliConverter::formattedDate();
                $month = JalaliConverter::monthNameFa($j["month"]) . " " . self::COLOR_MUTED . "(" . JalaliConverter::monthNameEn($j["month"]) . ")";
                $day = JalaliConverter::dayNameFa((int) $now->format("N"));

                $lines = [
                        self::COLOR_TITLE . "§l⌛ ساعت رسمی ایران§r",
                        "",
                        self::COLOR_DATE . "📅 تاریخ: " . self::COLOR_VALUE . "§l" . $date . "§r",
                        self::COLOR_DATE . "🗓 ماه: " . self::COLOR_VALUE . $month,
                        self::COLOR_EXTRA . "📌 روز هفته: " . self::COLOR_VALUE . $day,
                        self::COLOR_TIME . "⏰ ساعت: " . self::COLOR_VALUE . "§l" . $now->format("H:i:s") . "§r",
                        self::COLOR_MUTED . "🌐 منطقه زمانی: §7" . self::timezoneLabel(),
                        "",
                        self::COLOR_MUTED . "◈ §7ساخته شده توسط §d§lRohaM§r " . self::COLOR_MUTED . "◈",
                ];

                return implode("\n", $lines);
        }

        public static function chatSummary(): string {
                return "تاریخ: " . JalaliConverter::formattedDate() . " | ساعت: " . JalaliConverter::tehranNow()->format("H:i:s") . " (" . self::TIMEZONE . ")";
        }
}
