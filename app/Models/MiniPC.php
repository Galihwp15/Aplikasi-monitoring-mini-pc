<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class MiniPC extends Model
{
    use HasUuids;

    protected $table = "mini_pc";

    protected $guarded = [''];

    protected $keyType = "string";

    public $primaryKey = "id";

    public $timestamps = false;

    public function admin_wilayah()
    {
        return $this->belongsTo(UsersWilayah::class, "users_wilayah_id");
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, "wilayah_id");
    }
}
