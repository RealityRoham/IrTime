<?php

declare(strict_types=1);

namespace RohaM\IrTime;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;
use RohaM\IrTime\command\IrTimeCommand;
use RohaM\IrTime\form\FormResponseListener;

final class Loader extends PluginBase {

	protected function onEnable(): void {
		$this->getServer()->getCommandMap()->register("IrTime", new IrTimeCommand());
		$this->getServer()->getPluginManager()->registerEvents(new FormResponseListener(), $this);

		$this->getLogger()->info(TextFormat::GOLD . "IrTime v" . $this->getDescription()->getVersion() . TextFormat::GREEN . " by RohaM activated");
	}

	protected function onDisable(): void {
		$this->getLogger()->info(TextFormat::YELLOW . "IrTime deactivated");
	}
}
