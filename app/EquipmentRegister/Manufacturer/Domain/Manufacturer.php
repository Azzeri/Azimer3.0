<?php
namespace App\EquipmentRegister\Manufacturer\Domain;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerUseCase;
use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Policy\Activate\CanActivate;
use App\EquipmentRegister\Manufacturer\Domain\Policy\Deactivate\CanDeactivate;
use App\EquipmentRegister\Manufacturer\Domain\Policy\Register\CanRegister;
use App\EquipmentRegister\Manufacturer\Domain\Policy\Rename\CanRename;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerStatus;
use App\Shared\Domain\Aggregate\AggregateRootWithId;
use Database\Factories\ManufacturerFactory;
use Ecotone\Modelling\Attribute\Aggregate;
use Ecotone\Modelling\Attribute\CommandHandler;
use Ecotone\Modelling\Attribute\IdentifierMethod;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Aggregate encapsulating business logic of an equipment manufacturer
 */
#[UseFactory(ManufacturerFactory::class)]
#[Aggregate]
final class Manufacturer extends Model implements AggregateRootWithId
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * @inheritDoc
     */
    #[IdentifierMethod(identifierPropertyName: "id")]
    public function getId(): ?ManufacturerId
    {
        return ManufacturerId::fromString((string) $this->id);
    }

    /**
     * Register new manufacturer in system
     *
     * @param RegisterManufacturer $input
     * @return Manufacturer
     */
    #[CommandHandler(ManufacturerUseCase::REGISTER->value)]
    #[CanRegister]
    public static function register(RegisterManufacturer $input): static
    {
        $new = new self();
        $new->id = $input->id;
        $new->name = $input->name;
        $new->status = ManufacturerStatus::ACTIVE->value;
        return $new;
    }

    /**
     * Rename the manufacturer
     * 
     * @param RenameManufacturer $input
     * @return void
     */
    #[CommandHandler(ManufacturerUseCase::RENAME->value)]
    #[CanRename]
    public function rename(RenameManufacturer $input): void
    {
        $this->name = $input->name;
    }

    /**
     * Deactivate the manufacturer
     * 
     * @return void
     */
    #[CommandHandler(ManufacturerUseCase::DEACTIVATE->value)]
    #[CanDeactivate]
    public function deactivate(): void
    {
        $this->status = ManufacturerStatus::INACTIVE->value;
    }

    /**
     * Activate the manufacturer
     * 
     * @return void
     */
    #[CommandHandler(ManufacturerUseCase::ACTIVATE->value)]
    #[CanActivate]
    public function activate(): void
    {
        $this->status = ManufacturerStatus::ACTIVE->value;
    }
}
