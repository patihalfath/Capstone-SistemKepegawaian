<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word"
    xmlns="http://www.w3.org/TR/REC-html40">

<head>
    <meta charset="utf-8">
    <title>Absensi Bulan {{ strtoupper(\Carbon\Carbon::parse($dateInput)->translatedFormat('F Y')) }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm;
            mso-page-orientation: landscape;
        }

        body {
            font-family: "Arial", sans-serif;
            font-size: 11pt;
        }

        .kop {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .judul-bagian {
            font-weight: bold;
            margin-bottom: 10px;
        }

        table.main {
            border-collapse: collapse;
            width: 100%;
        }

        table.main th,
        table.main td {
            border: 1px solid black;
            padding: 3px;
            vertical-align: middle;
        }

        table.main th {
            font-weight: bold;
            text-align: center;
            font-size: 9pt;
        }

        table.main td {
            font-size: 9pt;
        }

        .col-no {
            width: 40px;
            text-align: center;
        }

        .col-nama {
            width: 240px;
        }

        .col-jabatan {
            width: 180px;
            text-align: center;
        }

        .col-tgl {
            width: 100px;
            text-align: center;
            font-size: 8pt;
        }

        .img-ttd {
            height: 30px;
            width: auto;
            display: block;
            margin: 0 auto;
        }

        .ttd-box {
            margin-top: 35px;
            width: 100%;
            border: none;
        }

        .ttd-box td {
            border: none;
        }

        .img-sign {
            height: 70px;
            width: auto;
        }
    </style>
</head>

<body>

    <div class="kop">
        KEMENTERIAN PERTAHANAN RI<br>
        BADAN TEKNOLOGI PERTAHANAN<br><br>
        ABSENSI ANGGOTA BAG DATIN SET BATEKHANKEMHAN<br>
        BULAN {{ strtoupper(\Carbon\Carbon::parse($dateInput)->translatedFormat('F Y')) }}
    </div>

    <div class="judul-bagian">BAG DATIN SET</div>

    <table class="main">
        <thead>
            <tr>
                <th rowspan="2" class="col-no">No</th>
                <th rowspan="2" class="col-nama">Nama / Pangkat / Gol / NIP / NRP</th>
                <th rowspan="2" class="col-jabatan">Jabatan</th>
                <th colspan="{{ count($dates) }}">Tanggal</th>
            </tr>
            <tr>
                @foreach ($dates as $d)
                    <th class="col-tgl">{{ $d->format('j') }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($pegawai as $i => $p)
                <tr>
                    <td class="col-no">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ strtoupper($p->nama_pegawai) }}</strong><br>
                        {{ $p->pangkat }}{{ $p->gol ? ' ' . $p->gol : '' }}<br>
                        {{ $p->nip ? 'NIP. ' . $p->nip : ($p->nrp ? 'NRP. ' . $p->nrp : '-') }}
                    </td>
                    <td>{{ $p->jabatan->jabatan ?? '-' }}</td>

                    @foreach ($dates as $d)
                        @php
                            $dateStr = $d->toDateString();
                            $att = $p->attendances->firstWhere('date', $dateStr);
                            $status = strtolower($att->status ?? '');
                            // Ambil base64 dari array yang sudah disiapkan controller
                            $imgB64 = $signatures[$p->id][$dateStr] ?? '';
                        @endphp
                        <td class="col-tgl">
                            @if ($imgB64)
                                {{-- Hadir / Terlambat → tampilkan TTD --}}
                                <img src="{{ $imgB64 }}" class="img-ttd" alt="TTD">
                            @elseif ($status === 'izin')
                                I
                            @elseif ($status === 'sakit')
                                S
                            @elseif ($status === 'alpa' || $status === 'alpha')
                                A
                            @elseif ($status === 'cuti')
                                C
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer TTD Kabag Datin --}}
    <table class="ttd-box">
        <tr>
            <td style="width:70%"></td>
            <td style="text-align:center;">
                Jakarta, {{ \Carbon\Carbon::parse($dateInput)->translatedFormat('F Y') }}<br>
                Kabag Datin,<br><br>
                @if ($kabagDatin)
                    <img src="{{ $kabagDatin }}" class="img-sign"><br>
                @else
                    <br><br><br><br>
                @endif
                <strong><u>{{ $kabagDatin->nama_pegawai ?? 'Syahrul Romadhan, S.E., M.M.' }}</u></strong><br>
                {{ $kabagDatin->pangkat ?? 'Kolonel' }} Cke NRP. {{ $kabagDatin->nrp ?? '11050016200871' }}
            </td>
        </tr>
    </table>

</body>

</html>
