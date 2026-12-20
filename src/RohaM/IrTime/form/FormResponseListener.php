<?php

declare(strict_types=1);

namespace RohaM\IrTime\form;

use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\ModalFormResponsePacket;

final class FormResponseListener implements Listener {

	public function onFormResponse(DataPacketReceiveEvent $event): void {
		$packet = $event->getPacket();
		if (!$packet instanceof ModalFormResponsePacket || $packet->formId !== IrTimeForm::formId()) {
			return;
		}

		$player = $event->getOrigin()->getPlayer();
		if ($player === null || !$player->isOnline()) {
			return;
		}

		$event->cancel();
		IrTimeForm::handleResponse($player, $packet->responseData);
	}
}
