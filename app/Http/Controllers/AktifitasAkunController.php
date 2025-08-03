<?php

namespace App\Http\Controllers;

use App\Models\AktifitasAkun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AktifitasAkunController extends Controller
{
    protected $aktifitas_akun;

    public function __construct()
    {
        $this->aktifitas_akun = new AktifitasAkun();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            if (Auth::user()->role == "admin") {
                $data["aktifitas_akun"] = $this->aktifitas_akun->get();
            } else {
                $data["aktifitas_akun"] = $this->aktifitas_akun
                    ->where("role", "teknisi")
                    ->orWhere("role", "admincabang")->get();
            }

            DB::commit();

            return view("apps.master.aktifitas-login.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }
}
