<?php

namespace App\Http\Controllers;

use App\Models\AktifitasAkun;
use App\Models\MiniPC;
use App\Models\Notifikasi;
use App\Models\TeknisiWilayah;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    protected $aktifitas_akun, $users, $mini_pc, $teknisi_wilayah, $notifikasi;

    public function __construct()
    {
        $this->aktifitas_akun = new AktifitasAkun();
        $this->users = new User();
        $this->mini_pc = new MiniPC();
        $this->teknisi_wilayah = new TeknisiWilayah();
        $this->notifikasi = new Notifikasi();
    }

    public function dashboard()
    {
        try {

            DB::beginTransaction();

            if (Auth::user()->role == "admin") {
                $data["aktifitas_akun"] = $this->aktifitas_akun->get();
                $data["admin"] = $this->users->where("role", "admin")->where("status", "1")->count();
                $data["admin_wilayah"] = $this->users->where("role", "admincabang")->where("status", "1")->count();
                $data["teknisi"] = $this->users->where("role", "teknisi")->where("status", "1")->count();
                $data["mini_pc"] = $this->mini_pc->where("status", "1")->count();
            } else if (Auth::user()->role == "teknisi") {

                $data["mini_pc"] = $this->mini_pc
                    ->where("wilayah_id", Auth::user()->teknisi_wilayah->wilayah->id)
                    ->get();

            } else if (Auth::user()->role == "admincabang") {
                $data["aktifitas_akun"] = $this->aktifitas_akun
                    // ->where("wilyah_id", Auth::user()->users_wilayah->wilayah_id)
                    ->where("role", "teknisi")
                    ->orWhere("role", "admincabang")
                    ->get();

                $data["teknisi"] = $this->teknisi_wilayah
                    ->where("wilayah_id", Auth::user()->users_wilayah->wilayah_id)
                    ->count();

                $data["mini_pc"] = $this->mini_pc
                    ->where("wilayah_id", Auth::user()->users_wilayah->wilayah_id)
                    ->count();

                $data["aktifitas_login"] = $this->aktifitas_akun
                    ->where("role", "teknisi")
                    ->orWhere("role", "admincabang")
                    ->count();

                $data["notifikasi"] = $this->notifikasi
                    ->where("wilayah_id", Auth::user()->users_wilayah->wilayah->id)
                    ->count();
            }

            DB::commit();

            if (Auth::user()->role == "admin") {
                return view("apps.master.dashboard", $data);
            } else if (Auth::user()->role == "teknisi") {
                return view("apps.master.dashboard-teknisi", $data);
            } else if (Auth::user()->role == "admincabang") {
                return view("apps.master.dashboard-admin-cabang", $data);
            }
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/logout")->with("error", $e->getMessage());
        }
    }
}
