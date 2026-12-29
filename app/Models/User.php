<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /** URL foto profil, mendukung path lama "uploads/..." dan disk "storage/...". */
    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->foto)) {
            return null;
        }

        $path = ltrim($this->foto, '/');
        $url  = str_starts_with($path, 'uploads/') ? asset($path) : asset('storage/' . $path);

        return $url . '?v=' . optional($this->updated_at)->timestamp;
    }

    /** Dua huruf inisial untuk avatar tanpa foto, gelar seperti "Dr." dan ", M.Kom." diabaikan. */
    public function getInisialAttribute(): string
    {
        $nama = explode(',', (string) $this->name)[0];
        $kata = array_values(array_filter(
            preg_split('/\s+/', trim($nama)),
            fn ($k) => $k !== '' && !str_ends_with($k, '.')
        ));

        if (!$kata) {
            return mb_strtoupper(mb_substr(trim((string) $this->name), 0, 2)) ?: '?';
        }

        $huruf = mb_substr($kata[0], 0, 1) . (count($kata) > 1 ? mb_substr(end($kata), 0, 1) : mb_substr($kata[0], 1, 1));

        return mb_strtoupper($huruf);
    }
}
