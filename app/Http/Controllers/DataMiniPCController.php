<?php

namespace App\Http\Controllers;

use App\Models\MiniPC;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DataMiniPCController extends Controller
{
    protected $mini_pc, $notifikasi;

    public function __construct()
    {
        $this->mini_pc = new MiniPC();
        $this->notifikasi = new Notifikasi();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["mini_pc"] = $this->mini_pc->get();

            DB::commit();

            return view("apps.master.mini-pc.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $this->mini_pc->create([
                "nama_mini_pc" => $request->nama_mini_pc,
                "wilayah_id" => Auth::user()->users_wilayah->wilayah->id,
                "tanggal_pembelian" => $request->tanggal_pembelian,
                "spesifikasi" => $request->spesifikasi
            ]);

            // broadcast(new TestWebSocket("Mini PC Baru"));

            DB::commit();

            return back()->with("success", "Data Berhasil di Tambahkan");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function change_status($id)
    {
        try {

            DB::beginTransaction();

            $cek = $this->mini_pc->where("id", $id)->first();

            if ($cek["status"] == "1") {
                $cek->update([
                    "status" => "0"
                ]);
            } else if ($cek["status"] == "0") {
                $cek->update([
                    "status" => "1"
                ]);
            }

            DB::commit();

            return back()->with("success", "Status Berhasil di Ubah");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {

            DB::beginTransaction();

            $this->mini_pc->where("id", $id)->delete();

            DB::commit();

            return back()->with("success", "Data Berhasil di Hapus");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {

            DB::beginTransaction();

            $data["edit"] = $this->mini_pc->where("id", $id)->first();

            DB::commit();

            return view("apps.master.mini-pc.edit", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $this->mini_pc->where("id", $id)->update([
                "nama_mini_pc" => $request->nama_mini_pc,
                "tanggal_pembelian" => $request->tanggal_pembelian,
                "spesifikasi" => $request->spesifikasi
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function show($id)
    {
        try {

            DB::beginTransaction();

            $data["detail"] = $this->mini_pc->where("id", $id)->first();
            $data["notifikasi"] = $this->notifikasi->where("mini_pc_id", $data["detail"]["id"])->get();

            DB::commit();

            return view("apps.master.monitoring.mini-pc.detail", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
