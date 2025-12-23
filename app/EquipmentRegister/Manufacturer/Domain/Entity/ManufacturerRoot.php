<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Entity;

use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerStatus;
use App\Shared\Domain\Aggregate\AggregateRootWithId;
use Ecotone\Modelling\Attribute\IdentifierMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Aggregate encapsulating business logic of an equipment manufacturer
 */
class ManufacturerRoot extends Model implements AggregateRootWithId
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
     * Get manufacturer status
     *
     * @return ManufacturerStatus
     */
    public function status(): ManufacturerStatus
    {
        return ManufacturerStatus::from($this->status);
    }
}
