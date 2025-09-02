<?php

namespace App\Http\Controllers;

use App\Events\NotifikasiEvent;
use App\Models\MiniPC;
use App\Models\Notifikasi;
use App\Models\PenangananKendala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PenangananMiniPCController extends Controller
{
    protected $penanganan, $notifikasi, $mini_pc;

    public function __construct()
    {
        $this->notifikasi = new Notifikasi();
        $this->penanganan = new PenangananKendala();
        $this->mini_pc = new MiniPC();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["penanganan"] = $this->penanganan->where("teknisi_id", Auth::user()->id)
                ->get();

            DB::commit();

            return view("apps.master.monitoring.pengerjaan-kendala.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function index_data()
    {
        try {

            DB::beginTransaction();

            $data["pengerjaan"] = $this->penanganan->get();

            DB::commit();

            return view("apps.master.pengerjaan-mini-pc.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function ambil_penanganan($id)
    {
        try {

            DB::beginTransaction();

            $notifikasi = $this->notifikasi->where("id", $id)->first();

            $this->penanganan->create([
                "mini_pc_id" => $notifikasi["mini_pc_id"],
                "wilayah_id" => $notifikasi["wilayah_id"],
                "notifikasi_id" => $id,
                "status_penanganan" => "pending",
                "teknisi_id" => Auth::user()->id,
                "tanggal_penanganan" => date("Y-m-d H:i:s")
            ]);

            $this->mini_pc->where("id", $notifikasi["mini_pc_id"])->update([
                "is_kendala" => "1"
            ]);

            $notifikasi->update([
                "tipe" => "sedang ditangani",
                "petugas_id" => Auth::user()->id,
                "tanggal_penanganan" => date("Y-m-d H:i:s")
            ]);

            event(new NotifikasiEvent($notifikasi));

            DB::commit();

            return redirect()
                ->to("/apps/master/monitoring/pengerjaan-kendala")
                ->with("success", "Penanganan Telah di Ambil");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function selesai_ditangani($id)
    {
        try {
            DB::beginTransaction();

            $penanganan = $this->penanganan->where("id", $id)->first();
            $miniPc = $this->mini_pc->where("id", $penanganan["mini_pc_id"])->first();
            $notifikasi = $this->notifikasi->where("id", $penanganan["notifikasi_id"])->first();

            // Cek jika data tidak ditemukan sebelum melakukan update
            if (!$penanganan || !$miniPc || !$notifikasi) {
                DB::rollBack();
                return back()->with("error", "Data tidak ditemukan.");
            }

            $notifikasi->update([
                "tipe" => "selesai",
                "tanggal_solved" => date("Y-m-d H:i:s")
            ]);

            $miniPc->update([
                "is_kendala" => "0"
            ]);

            $penanganan->update([
                "status_penanganan" => "solved"
            ]);

            DB::commit();

            if ($miniPc->ip_address) {
                try {
                    $response = Http::timeout(5)->get("http://{$miniPc->ip_address}:8888/reset");
                    if ($response->successful()) {
                        // Log atau beri notifikasi jika berhasil
                        // echo "Perintah reset berhasil dikirim.";
                    } else {
                        // Log jika gagal
                        // echo "Gagal mengirim perintah reset ke perangkat.";
                    }
                } catch (\Exception $e) {
                    // Log jika terjadi error koneksi
                    // echo "Koneksi ke perangkat gagal: " . $e->getMessage();
                }
            }
            // ========================================================

            event(new NotifikasiEvent($notifikasi)); // letakkan di sini untuk memastikan event terkirim setelah data commit

            return back()->with("success", "Kendala Sudah Ditangani");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with("error", $e->getMessage());
        }
    }

    public function row_data($mini_pc_id)
    {
        $item = $this->mini_pc::where("id", $mini_pc_id)
            ->first();
        $html = view('apps.master.monitoring.dashboard-teknisi-row', [
            'item' => $item,
        ])->render();

        return response()->json([
            'html' => $html,
            'wilayah_id' => $item['wilayah_id']
        ]);
    }
}
