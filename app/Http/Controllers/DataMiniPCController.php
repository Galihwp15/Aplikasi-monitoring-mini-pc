<?php

namespace App\Http\Controllers;

use App\Events\TestWebSocket;
use App\Models\MiniPC;
use App\Models\UsersWilayah;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataMiniPCController extends Controller
{
    protected $mini_pc, $wilayah, $users_wilayah;

    public function __construct()
    {
        $this->mini_pc = new MiniPC();
        $this->wilayah = new Wilayah();
        $this->users_wilayah = new UsersWilayah();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["mini_pc"] = $this->mini_pc->get();
            $data["wilayah"] = $this->wilayah->get();
            $data["users_wilayah"] = $this->users_wilayah->get();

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
                "users_wilayah_id" => $request->users_wilayah_id,
                "wilayah_id" => $request->wilayah_id
            ]);

            broadcast(new TestWebSocket("Mini PC Baru"));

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

            $data["wilayah"] = $this->wilayah->get();
            $data["users_wilayah"] = $this->users_wilayah->get();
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
                "users_wilayah_id" => $request->users_wilayah_id,
                "wilayah_id" => $request->wilayah_id
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
