<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasUuids;

    protected $guarded = [''];

    public function users_wilayah()
    {
        return $this->belongsTo(UsersWilayah::class, "id", "users_id");
    }

    public function teknisi_wilayah()
    {
        return $this->belongsTo(TeknisiWilayah::class, "id", "users_id");
    }
}
