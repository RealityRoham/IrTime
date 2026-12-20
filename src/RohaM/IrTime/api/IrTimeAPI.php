<?php

declare(strict_types=1);

namespace RohaM\IrTime\api;

use RohaM\IrTime\task\TimeSyncTask;
use RohaM\IrTime\utils\JalaliConverter;
use RohaM\IrTime\utils\TimeFormatter;

final class IrTimeAPI {

	private function __construct() {
	}

	public static function getDate(string $separator = "/"): string {
		return JalaliConverter::formattedDate($separator);
	}

	public static function getTime(): string {
		return JalaliConverter::tehranNow()->format("H:i:s");
	}

	public static function getDateTime(string $separator = "/"): string {
		return JalaliConverter::formattedDateTime($separator);
	}

	public static function getJalaliDate(): array {
		return JalaliConverter::currentJalali();
	}

	public static function getJalaliYear(): int {
		return JalaliConverter::currentJalali()["year"];
	}

	public static function getJalaliMonth(): int {
		return JalaliConverter::currentJalali()["month"];
	}

	public static function getJalaliDay(): int {
		return JalaliConverter::currentJalali()["day"];
	}

	public static function getMonthNameEn(int $month): string {
		return JalaliConverter::monthNameEn($month);
	}

	public static function getMonthNameFa(int $month): string {
		return JalaliConverter::monthNameFa($month);
	}

	public static function getDayNameEn(int $isoDay): string {
		return JalaliConverter::dayNameEn($isoDay);
	}

	public static function getDayNameFa(int $isoDay): string {
		return JalaliConverter::dayNameFa($isoDay);
	}

	public static function getTimezoneLabel(): string {
		return TimeFormatter::timezoneLabel();
	}

	public static function getGameTicksForRealTime(): int {
		return TimeSyncTask::realTimeToTicks();
	}
}
