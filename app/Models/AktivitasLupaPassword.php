<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AktivitasLupaPassword extends Model
{
    use HasUuids;

    protected $table = "aktivitas_lupa_password";

    protected $guarded = [''];

    protected $keyType = "string";

    public $primaryKey = "id";

    public $timestamps = false;

    public function users()
    {
        return $this->belongsTo(User::class, "username", "username");
    }
}
