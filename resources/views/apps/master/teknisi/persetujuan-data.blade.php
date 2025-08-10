<form action="{{ url('/apps/master/teknisi/' . $detail['id'] . '/approved-data') }}" method="POST">
    @csrf
    @method("PUT")
    <div class="modal-body">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td style="width: 35%">Nama</td>
                    <td class="text-center" style="width: 5%">:</td>
                    <td>
                        {{ $detail["users"]["nama"] }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 35%">Username</td>
                    <td class="text-center" style="width: 5%">:</td>
                    <td>
                        {{ $detail["users"]["username"] }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 35%">Nomor HP</td>
                    <td class="text-center" style="width: 5%">:</td>
                    <td>
                        {{ $detail["users"]["nomor_hp"] }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 35%">Alamat</td>
                    <td class="text-center" style="width: 5%">:</td>
                    <td>
                        {{ $detail["users"]["alamat"] }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 35%">Wilayah Cakupan</td>
                    <td class="text-center" style="width: 5%">:</td>
                    <td>
                        {{ $detail["wilayah"]["golongan"] }} - {{ $detail["wilayah"]["daerah"] }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 35%">Status Akun</td>
                    <td class="text-center" style="width: 5%">:</td>
                    <td>
                        @if ($detail["users"]["status"] == 1)
                            <span class="badge bg-success text-uppercase text-white" style="font-size: 14px;">
                                Akun Aktif
                            </span>
                        @elseif($detail["users"]["status"] == 0)
                            <span class="badge bg-danger text-uppercase text-white" style="font-size: 14px">
                                Akun Tidak Aktif
                            </span>
                        @endif
                    </td>
                </tr>
                @if ($detail["approved"] == "1")
                    <td style="width: 35%">Tanggal Approved</td>
                    <td class="text-center" style="width: 5%">:</td>
                    <td>
                        {{ \Carbon\Carbon::parse($detail['tanggal_approved'])->translatedFormat('d F Y H:i:s') }}
                    </td>
                @endif
            </tbody>
        </table>
    </div>
    @if ($detail['approved'] == "0" && Auth::user()->role == "admin")
    <div class="modal-footer">
        <button onclick="return confirm('Apakah Data Ini Ingin Disetujui?')" type="submit" class="btn btn-success btn-sm">
            <i class="fa fa-check"></i> Setujui
        </button>
    </div>
    @endif
</form>
