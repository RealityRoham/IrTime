<?php

declare(strict_types=1);

namespace RohaM\IrTime\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use RohaM\IrTime\form\IrTimeForm;
use RohaM\IrTime\utils\TimeFormatter;

final class IrTimeCommand extends Command {

	public function __construct() {
		parent::__construct(
			"irtime",
			"نمایش ساعت و تاریخ دقیق ایران در فرم",
			"/irtime",
			["irt", "iran-time", "tehtime"],
		);
		$this->setPermission("irtime.use");
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): bool {
		if (!$this->testPermission($sender)) {
			return false;
		}

		if ($sender instanceof Player) {
			IrTimeForm::send($sender);
			return true;
		}

		$sender->sendMessage(TextFormat::GOLD . "[IrTime] " . TextFormat::WHITE . TimeFormatter::chatSummary());
		return true;
	}
}
