<?php

namespace App\Models;

use Illuminate\Foundation\Auth\Member as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Member extends Authenticatable implements JWTSubject
{
    use HasApiTokens;
    use Notifiable;

    protected $table = 'p_members';

    protected $fillable = [
        'slug',
        'full_name',
        'phone_number',
        'password',
        'institution',
        'major',
        'position',
        'is_active',
    ];

    // Rest omitted for brevity

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class, 'id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class, 'id');
    }
}
