<?php

namespace App\Models;

use App\Mail\NotificationMail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class Admin extends Authenticatable
{
    use Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Email a branded reset link pointing at the admin console reset form.
     */
    public function sendPasswordResetNotification($token): void
    {
        $url = route('admin.password.reset', ['token' => $token, 'email' => $this->email]);

        Mail::to($this->email)->send(new NotificationMail(
            'Reset your Unique Equity Markets admin password',
            'Admin password reset requested',
            $this->name,
            [
                'We received a request to reset the password for your Unique Equity Markets administrator account.',
                'Click the button below to choose a new password. This link expires in 60 minutes.',
            ],
            [],
            'If you did not request this, ignore this email and consider notifying your security team — your password will stay the same.',
            'Reset admin password',
            $url,
        ));
    }
}
