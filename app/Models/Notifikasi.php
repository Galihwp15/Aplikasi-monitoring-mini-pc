<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasUuids;

    protected $table = "notifikasi";

    protected $guarded = [''];

    protected $keyType = "string";

    public $primaryKey = "id";

    public $timestamps = false;

    public function mini_pc()
    {
        return $this->belongsTo(MiniPC::class, "mini_pc_id");
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, "wilayah_id");
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, "petugas_id");
    }
}
