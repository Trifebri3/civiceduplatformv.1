<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; // WAJIB DIIMPORT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\ProgramRegistration;
use App\Models\ProgramInvitation;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail // TAMBAHKAN IMPLEMENTASI INI
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nomor_induk', // Kolom Baru
        'role',        // Kolom Baru
        'is_active',   // Kolom Baru
        'has_answered_screening',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'is_active' => 'boolean', // Pastikan dicast ke boolean
            'role' => 'integer',      // Pastikan dicast ke integer
        ];
    }



    public function sendEmailVerificationNotification()
{
    $this->notify(new class extends VerifyEmail {
        public function toMail($notifiable)
        {
            $url = $this->verificationUrl($notifiable);
            return (new MailMessage)
                ->subject('Aktivasi Akun CIVILIANZ')
                ->greeting('Halo, ' . $notifiable->name . '!')
                ->line('Terima kasih telah bergabung. Silakan klik tombol di bawah untuk verifikasi email Anda.')
                ->action('Verifikasi Email Sekarang', $url)
                ->line('Jika Anda tidak merasa mendaftar, abaikan email ini.')
                ->salutation('Salam, Tim CIVILIANZ');
        }
    });
}

public function sendPasswordResetNotification($token)
{
    $this->notify(new class($token) extends ResetPassword {
        public function toMail($notifiable)
        {
            $url = url(route('password.reset', [
                'token' => $this->token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Reset Password CIVILIANZ')
                ->greeting('Halo!')
                ->line('Kami menerima permintaan reset password untuk akun Anda.')
                ->action('Reset Password', $url)
                ->line('Link ini akan kedaluwarsa dalam 60 menit.')
                ->line('Jika Anda tidak meminta ini, tidak ada tindakan lebih lanjut.')
                ->salutation('Terima kasih, Admin CIVILIANZ');
        }
    });
}


// Tambahkan di dalam class User
/**
 * Relasi ke tabel pendaftaran program
 */
public function registrations()
{
    // Sesuaikan 'ProgramRegistration' dengan nama model pendaftaran Anda
    return $this->hasMany(ProgramRegistration::class);
}

/**
 * Relasi ke tabel undangan Fase 2
 */
public function invitations()
{
    return $this->hasMany(ProgramInvitation::class);
}
public function torSubmissions(): HasMany
    {
        // Pastikan nama model 'Fase2TorSubmission' sudah sesuai dengan yang kamu buat
        return $this->hasMany(Fase2TorSubmission::class, 'user_id');
    }

}