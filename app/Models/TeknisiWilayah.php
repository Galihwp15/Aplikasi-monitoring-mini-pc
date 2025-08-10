<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TeknisiWilayah extends Model
{
    use HasUuids;

    protected $table = "teknisi_wilayah";

    protected $guarded = [''];

    protected $keyType = "string";

    public $primaryKey = "id";

    public $timestamps = false;

    public function users()
    {
        return $this->belongsTo(User::class, "users_id");
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, "wilayah_id");
    }
}
