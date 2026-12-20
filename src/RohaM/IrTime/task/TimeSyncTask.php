<?php

declare(strict_types=1);

namespace RohaM\IrTime\task;

use DateTime;
use DateTimeZone;
use Exception;
use pocketmine\scheduler\Task;
use RohaM\IrTime\Loader;

final class TimeSyncTask extends Task {

        public const DEFAULT_TIMEZONE = "Asia/Tehran";

        private const TICKS_PER_DAY = 24000;

        private const TICKS_PER_MINUTE = 1000 / 60;

        private const MINUTES_AT_DAWN = 360;

        public function __construct(
                private Loader $plugin,
        ) {}

        public function onRun(): void {
                $ticks = self::realTimeToTicks();

                foreach ($this->plugin->getServer()->getWorldManager()->getWorlds() as $world) {
                        $world->setTime($ticks);
                }
        }

        public static function realTimeToTicks(string $timezone = self::DEFAULT_TIMEZONE): int {
                try {
                        $now = new DateTime("now", new DateTimeZone($timezone));
                } catch (Exception) {
                        $now = new DateTime();
                }

                $minutes = ((int) $now->format("H")) * 60 + (int) $now->format("i");
                $ticks = (int) round(($minutes - self::MINUTES_AT_DAWN) * self::TICKS_PER_MINUTE);

                return (($ticks % self::TICKS_PER_DAY) + self::TICKS_PER_DAY) % self::TICKS_PER_DAY;
        }
}
