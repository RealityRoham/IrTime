<?php

declare(strict_types=1);

namespace RohaM\IrTime\scorehud;

use Ifera\ScoreHud\event\TagsResolveEvent;
use pocketmine\event\Listener;
use RohaM\IrTime\api\IrTimeAPI;

final class IrTimeTagResolveListener implements Listener {

	public function onTagResolve(TagsResolveEvent $event): void {
		$tag = $event->getTag();

		switch ($tag->getName()) {
			case "ir.time":
				$tag->setValue(IrTimeAPI::getTime());
			break;
			case "ir.date":
				$tag->setValue(IrTimeAPI::getDate());
			break;
		}
	}
}
