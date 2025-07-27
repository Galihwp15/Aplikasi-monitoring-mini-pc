<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AktifitasAkun extends Model
{
    use HasUuids;

    protected $table = "aktifitas_akun";

    protected $guarded = [''];

    protected $keyType = "string";

    public $primaryKey = "id";

    public $timestamps = false;

    public function users()
    {
        return $this->belongsTo(User::class, "users_id");
    }
}
