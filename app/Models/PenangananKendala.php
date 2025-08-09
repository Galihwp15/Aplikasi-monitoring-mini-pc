<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PenangananKendala extends Model
{
    use HasUuids;

    protected $table = "penanganan_kendala";

    protected $guarded = [''];

    protected $keyType = "string";

    public $primaryKey = "id";

    public $timestamps = false;

    public function mini_pc()
    {
        return $this->belongsTo(MiniPC::class, "mini_pc_id");
    }

    public function notifikasi()
    {
        return $this->belongsTo(Notifikasi::class, "notifikasi_id");
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, "teknisi_id");
    }
}
