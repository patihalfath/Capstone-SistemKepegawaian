<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class User extends Authenticatable
{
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
        'type'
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
        ];
    }

    /**
     * Interact with the user's first name.
     *
     * @param  string  $value
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function type(): Attribute
    {
        return new Attribute(
            // BUG-10 FIX: Tambah ?? 'user' agar aman jika nilai type di luar range 0/1/2
            get: fn($value) => ["user", "manager", "admin"][$value] ?? 'user',
        );
    }

    // Ubah dari hasMany ke hasOne
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'user_id');
    }

    public function sendPasswordResetNotification($token)
    {
        $url = url(route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false));

        $this->notify(new class($url) extends ResetPassword {
            protected $url;
            public function __construct($url)
            {
                $this->url = $url;
            }

            public function toMail($notifiable)
            {
                return (new MailMessage)
                    ->subject('Permintaan Atur Ulang Kata Sandi Akun Anda')
                    ->greeting('Halo, ' . $notifiable->name . '!') // Menggunakan nama user
                    ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.')
                    ->line('Jangan khawatir, cukup klik tombol di bawah ini untuk mengamankan kembali akun Anda:')
                    ->action('Atur Ulang Kata Sandi', $this->url)
                    ->line('Demi keamanan, tautan ini hanya berlaku selama **60 menit** ke depan.')
                    ->line('Jika Anda tidak merasa melakukan permintaan ini, abaikan pesan ini atau hubungi tim support kami.')
                    ->salutation('Salam hangat, Tim ' . config('app.name'));
            }
        });
    }
}
