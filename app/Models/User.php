<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'fase_kelas', 'rombel_id', 'semester_aktif', 'nis', 'rayon', 'pembimbing_siswa', 'sekolah', 'foto_profil', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function rombel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Rombel::class, 'rombel_id');
    }

    public function portfolios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Portfolio::class, 'user_id');
    }

    public function readingProgresses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ReadingProgress::class, 'user_id');
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        if (empty($words) || empty($words[0])) {
            return 'BK';
        }
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($words[0], 0, 2));
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->foto_profil) {
            $publicFile = public_path('storage/' . $this->foto_profil);
            $storageFile = storage_path('app/public/' . $this->foto_profil);

            if (file_exists($publicFile)) {
                return asset('storage/' . $this->foto_profil) . '?v=' . filemtime($publicFile);
            }

            if (file_exists($storageFile)) {
                // Pastikan disinkronkan ke folder public/storage jika belum ada
                @copy($storageFile, $publicFile);
                return asset('storage/' . $this->foto_profil) . '?v=' . filemtime($storageFile);
            }
        }
        return null;
    }

    public function hasCompletedOnboarding(): bool
    {
        return !is_null($this->fase_kelas) && !is_null($this->rombel_id) && !is_null($this->semester_aktif);
    }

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
}
