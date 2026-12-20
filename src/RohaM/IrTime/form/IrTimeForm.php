<?php

declare(strict_types=1);

namespace RohaM\IrTime\form;

use pocketmine\network\mcpe\protocol\ModalFormRequestPacket;
use pocketmine\player\Player;
use RohaM\IrTime\utils\TimeFormatter;

final class IrTimeForm {

	private const FORM_ID = 1229471565;

	private function __construct() {
	}

	public static function send(Player $player): void {
		if (!$player->isOnline()) {
			return;
		}
		$player->getNetworkSession()->sendDataPacket(ModalFormRequestPacket::create(self::FORM_ID, self::payload()));
	}

	public static function formId(): int {
		return self::FORM_ID;
	}

	public static function handleResponse(Player $player, string $responseData): bool {
		$data = json_decode($responseData, true);
		if (is_array($data) && ($data["button"] ?? -1) === 0) {
			self::send($player);
			return true;
		}
		return false;
	}

	private static function payload(): string {
		return json_encode([
			"type" => "form",
			"title" => "§l§e🕰 IrTime §r§8» §bساعت ایران",
			"content" => TimeFormatter::formContent(),
			"buttons" => [
				["text" => "§l§a⟳ بروزرسانی\n§r§7نمایش دوباره زمان لحظه‌ای"],
				["text" => "§l§c✖ بستن\n§r§7خروج از فرم"],
			],
		], JSON_UNESCAPED_UNICODE);
	}
}
