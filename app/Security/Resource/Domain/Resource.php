<?php
namespace App\Security\Resource\Domain;

use App\Security\Role\Domain\Role;
use Ecotone\Modelling\Attribute\Aggregate;
use Illuminate\Database\Eloquent\Model;

// #[Aggregate()]
class Resource extends Model
{
    protected $fillable = [
        'name'
    ];
    
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}