<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfilSayaController extends Controller
{
    protected $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["profil"] = $this->users->where("id", Auth::user()->id)->first();

            DB::commit();

            return view("apps.master.profil-saya.index", $data);

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $this->users->where("id", $id)->update([
                "nama" => $request->nama,
                "nomor_hp" => $request->nomor_hp,
                "alamat" => $request->alamat
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
