<?php

declare(strict_types=1);

namespace alvin0319\CustomItemLoader\item\properties\component;

use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;

/**
 * Reef: pushes extra per-block (not tag-based) destroy speed entries onto the
 * minecraft:digger component, creating it first if no {@see DiggerComponent} already did.
 * Rebuild-safe: survives CustomItemProperties::getNbt(true) because it participates
 * in the normal Component build/process lifecycle instead of mutating the NBT tree directly.
 */
final class ExtraDiggerSpeedComponent extends Component{

	public function __construct(
		private readonly int $speed,
		private readonly array $blocks
	){
	}

	public function getName() : string{
		return "reef_extra_digger_speed";
	}

	public function buildComponent(CompoundTag $rootNBT) : void{
		$componentNBT = $rootNBT->getCompoundTag(self::TAG_COMPONENTS);
		if($componentNBT->getCompoundTag(DiggerComponent::TAG_DIGGER) === null){
			$componentNBT->setTag(DiggerComponent::TAG_DIGGER, CompoundTag::create()
				->setByte(DiggerComponent::TAG_USE_EFFICIENCY, 1)
				->setTag(DiggerComponent::TAG_DESTROY_SPEEDS, new ListTag([])));
		}
	}

	public function processComponent(CompoundTag $rootNBT) : void{
		$destroySpeeds = $rootNBT->getCompoundTag(self::TAG_COMPONENTS)
			->getCompoundTag(DiggerComponent::TAG_DIGGER)
			->getListTag(DiggerComponent::TAG_DESTROY_SPEEDS);
		foreach($this->blocks as $block){
			$destroySpeeds->push(CompoundTag::create()
				->setString("block", $block)
				->setInt("speed", $this->speed));
		}
	}
}
