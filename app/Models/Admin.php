<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ForgetPasswordNotification;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable implements CanResetPasswordContract 
{
    use Notifiable  , CanResetPassword ,HasRoles , HasUlids;
    use HasFactory;
    protected $guarded = [];

        public function sendPasswordResetNotification($token)
    {
        $this->notify(new ForgetPasswordNotification($token, 'admin'));
    }

}