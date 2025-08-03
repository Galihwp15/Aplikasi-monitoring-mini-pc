<?php

namespace App\Http\Controllers;

use App\Models\AktifitasAkun;
use App\Models\MiniPC;
use App\Models\TeknisiWilayah;
use App\Models\User;
use Google\Auth\OAuth2;
use Google_Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class DashboardController extends Controller
{
    protected $aktifitas_akun, $users, $mini_pc, $teknisi_wilayah;

    public function __construct()
    {
        $this->aktifitas_akun = new AktifitasAkun();
        $this->users = new User();
        $this->mini_pc = new MiniPC();
        $this->teknisi_wilayah = new TeknisiWilayah();
    }

    public function saveToken(Request $request)
    {
        $user = Auth::user();
        $user->device_token = $request->token;
        $user->save();

        return response()->json(['success' => true]);
    }

    public function sendNotification(Request $request)
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/firebase.json'));
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->useApplicationDefaultCredentials();

        $accessToken = $client->fetchAccessTokenWithAssertion()['access_token'];

        $projectId = 'iot-monitoring-163bf';

        $users = User::whereNotNull('device_token')->get();

        foreach ($users as $user) {
            $token = $user->device_token;

            $response = Http::withToken($accessToken)->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                "message" => [
                    "token" => $token,
                    "notification" => [
                        "title" => "Test Data",
                        "body" => "Ini pesan massal ke semua user",
                    ],
                ]
            ]);
        }

        return back()->with("success", "Berhasil Cuy");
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
                    ->where("role", "teknisi")
                    ->orWhere("role", "admincabang")
                    ->get();

                $data["teknisi"] = $this->teknisi_wilayah
                    ->where("status", "1")
                    ->where("wilayah_id", Auth::user()->users_wilayah->wilayah_id)
                    ->count();

                $data["aktifitas_login"] = $this->aktifitas_akun
                    ->where("role", "teknisi")
                    ->orWhere("role", "admincabang")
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
