<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'theme',
        'locale',
        'text_scale',
        'bio',
        'avatar',
        'social_links',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'social_links' => 'array',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relación: Un usuario tiene muchos proyectos
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Obtener la URL del perfil público
     */
    public function getPublicProfileUrlAttribute()
    {
        return route('public.profile', $this->username);
    }

    /**
     * Scope para usuarios con proyectos publicados
     */
    public function scopeWithPublishedProjects($query)
    {
        return $query->whereHas('projects', function ($q) {
            $q->where('is_published', true);
        });
    }

     /**
     * Obtener enlaces sociales como array accesible
     */
    public function getSocialLink($platform)
    {
        return $this->social_links[$platform] ?? null;
    }

    /**
     * Obtener URL del avatar o usar uno por defecto
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }
}
