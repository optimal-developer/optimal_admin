<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\Scopes\ProgramCategoryScope;

class Member extends Authenticatable implements FilamentUser, JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ProgramCategoryScope);
    }

    protected $table = 'p_members';

    protected $fillable = [
        'id',
        'slug',
        'role_id',
        'full_name',
        'phone_number',
        'password',
        'institution_id',
        'major_id',
        'position',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class, 'institution_id', 'id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id', 'id');
    }

    public function role()
    {
        return $this->belongsTo(UserRoles::class, 'role_id', 'id');
    }

    public function transaction()
    {
        return $this->belongsToMany(IsbnProgramTransaction::class, 'member_id', 'id');
    }

    public function isbn_program_transaction()
    {
        return $this->belongsToMany(IsbnProgramTransaction::class, 'member_id', 'id');
    }

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return str_ends_with($this->role_id, '@yourdomain.com') && $this->hasVerifiedEmail();
    }
}
