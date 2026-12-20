<?php

declare(strict_types=1);

namespace RohaM\IrTime;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;
use RohaM\IrTime\command\IrTimeCommand;
use RohaM\IrTime\form\FormResponseListener;
use RohaM\IrTime\scorehud\IrTimeTagResolveListener;
use RohaM\IrTime\scorehud\IrTimeTagUpdateTask;

final class Loader extends PluginBase {

	protected function onEnable(): void {
		$this->saveDefaultConfig();

		$this->getServer()->getCommandMap()->register("IrTime", new IrTimeCommand());
		$this->getServer()->getPluginManager()->registerEvents(new FormResponseListener(), $this);

		if ($this->initScoreHud()) {
			$this->getLogger()->info(TextFormat::AQUA . "ScoreHud detected: {ir.time} and {ir.date} tags are now available");
		}

		$this->getLogger()->info(TextFormat::GOLD . "IrTime v" . $this->getDescription()->getVersion() . TextFormat::GREEN . " by RohaM activated");
	}

	protected function onDisable(): void {
		$this->getLogger()->info(TextFormat::YELLOW . "IrTime deactivated");
	}

	private function initScoreHud(): bool {
		$scoreHud = $this->getServer()->getPluginManager()->getPlugin("ScoreHud");
		if ($scoreHud === null || !$scoreHud->isEnabled()) {
			return false;
		}

		$this->getServer()->getPluginManager()->registerEvents(new IrTimeTagResolveListener(), $this);
		$period = max(1, (int) $this->getConfig()->getNested("scorehud.update-period-seconds", 1));
		$this->getScheduler()->scheduleRepeatingTask(new IrTimeTagUpdateTask($this), $period * 20);

		return true;
	}
}
