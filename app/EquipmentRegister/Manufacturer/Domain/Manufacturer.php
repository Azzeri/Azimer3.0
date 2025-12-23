<?php
namespace App\EquipmentRegister\Manufacturer\Domain;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerUseCase;
use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Entity\ManufacturerRoot;
use App\EquipmentRegister\Manufacturer\Domain\Policy\CanActivatePolicy;
use App\EquipmentRegister\Manufacturer\Domain\Policy\CanDeactivatePolicy;
use App\EquipmentRegister\Manufacturer\Domain\Policy\CanRegisterPolicy;
use App\EquipmentRegister\Manufacturer\Domain\Policy\CanRenamePolicy;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerStatus;
use Database\Factories\ManufacturerFactory;
use Ecotone\Messaging\Attribute\Parameter\Reference;
use Ecotone\Modelling\Attribute\Aggregate;
use Ecotone\Modelling\Attribute\CommandHandler;
use Illuminate\Database\Eloquent\Attributes\UseFactory;

/**
 * Aggregate encapsulating business logic of an equipment manufacturer
 */
#[Aggregate]
#[UseFactory(ManufacturerFactory::class)]
final class Manufacturer extends ManufacturerRoot
{
    /**
     * Register new manufacturer in system
     */
    #[CommandHandler(ManufacturerUseCase::REGISTER->value)]
    public static function register(
        RegisterManufacturer $input,
        #[Reference()] CanRegisterPolicy $policy,
    ): static {
        $policy->assert();

        $new = new self();
        $new->id = $input->id;
        $new->name = $input->name;
        $new->status = ManufacturerStatus::ACTIVE->value;
        return $new;
    }

    /**
     * Rename the manufacturer
     */
    #[CommandHandler(ManufacturerUseCase::RENAME->value)]
    public function rename(
        RenameManufacturer $command,
        #[Reference()] CanRenamePolicy $policy
    ): void {
        $policy->assert();
        $this->name = $command->name;
    }

    /**
     * Deactivate the manufacturer
     */
    #[CommandHandler(ManufacturerUseCase::DEACTIVATE->value)]
    public function deactivate(#[Reference()] CanDeactivatePolicy $policy): void
    {
        $policy->assert($this);
        $this->status = ManufacturerStatus::INACTIVE->value;
    }

    /**
     * Activate the manufacturer
     */
    #[CommandHandler(ManufacturerUseCase::ACTIVATE->value)]
    public function activate(#[Reference()] CanActivatePolicy $policy): void
    {
        $policy->assert($this);
        $this->status = ManufacturerStatus::ACTIVE->value;
    }
}
