<?php

declare(strict_types=1);

namespace RohaM\IrTime\scorehud;

use Ifera\ScoreHud\event\PlayerTagUpdateEvent;
use Ifera\ScoreHud\scoreboard\ScoreTag;
use pocketmine\scheduler\Task;
use RohaM\IrTime\api\IrTimeAPI;
use RohaM\IrTime\Loader;

final class IrTimeTagUpdateTask extends Task {

	public function __construct(
		private Loader $plugin,
	) {}

	public function onRun(): void {
		$time = IrTimeAPI::getTime();
		$date = IrTimeAPI::getDate();

		foreach ($this->plugin->getServer()->getOnlinePlayers() as $player) {
			(new PlayerTagUpdateEvent($player, new ScoreTag("ir.time", $time)))->call();
			(new PlayerTagUpdateEvent($player, new ScoreTag("ir.date", $date)))->call();
		}
	}
}
