<?php

namespace App\Http\Controllers;

use App\Models\AktifitasAkun;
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
    protected $aktifitas_akun;

    public function __construct()
    {
        $this->aktifitas_akun = new AktifitasAkun();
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

            $data["aktifitas_akun"] = $this->aktifitas_akun->get();

            DB::commit();

            // return view("apps.master.dashboard", $data);
            if (Auth::user()->role == "admin") {
                return view("apps.master.dashboard", $data);
            } else if (Auth::user()->role == "teknisi") {
                return view("apps.master.dashboard-teknisi");
            } else if (Auth::user()->role == "admincabang") {
                return view("apps.master.dashboard-admin-cabang", $data);
            }
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/logout")->with("error", $e->getMessage());
        }
    }
}
