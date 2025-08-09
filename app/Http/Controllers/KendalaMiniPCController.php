<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KendalaMiniPCController extends Controller
{
    protected $kendala;

    public function __construct()
    {
        $this->kendala = new Notifikasi();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            if (Auth::user()->role == "admin") {
                $data["kendala"] = $this->kendala->where("tipe", "kendala")->get();
            } else if (Auth::user()->role == "admincabang") {
                $data["kendala"] = $this->kendala->where("wilayah_id", Auth::user()->users_wilayah->wilayah->id)
                    ->where("tipe", "kendala")
                    ->get();
            }

            DB::commit();

            return view("apps.master.kendala-mini-pc.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }
}
