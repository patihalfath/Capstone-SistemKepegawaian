@extends('layout.app')

@section('konten-title', 'Analitik Kehadiran')

@push('styles')
<style>
/* ══════════════════════════════════════════════════════════
   CSS VARIABEL & KOMPONEN ANALITIK
   (Dark mode dihapus sesuai kebijakan proyek kemhanyes)
   ══════════════════════════════════════════════════════════ */
:root {
    --ak-primary:    #810202;
    --ak-gold:       #d4af37;
    --ak-surface:    #fff;
    --ak-surface2:   #fdfbfb;
    --ak-border:     #f0e0e0;
    --ak-text:       #1a252f;
    --ak-muted:      #7a4a4a;
    --ak-radius:     15px;
    --ak-shadow:     0 10px 20px rgba(0,0,0,.05);
}

/* ── Kartu umum ─────────────────────────────────────────── */
.ak-card {
    background:    var(--ak-surface);
    border:        1px solid var(--ak-border);
    border-radius: var(--ak-radius);
    box-shadow:    var(--ak-shadow);
    transition:    transform .2s;
}
.ak-card:hover { transform: translateY(-2px); }

/* ── KPI ────────────────────────────────────────────────── */
.kpi-card  { padding: 1.2rem 1.4rem; }
.kpi-value { font-size: 2rem; font-weight: 800; color: var(--ak-text); line-height: 1; }
.kpi-label { font-size: .72rem; color: var(--ak-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .5px; margin-top: .25rem; }
.kpi-pct   { font-size: .78rem; font-weight: 700; margin-top: .4rem; }

/* ── Progress bar ───────────────────────────────────────── */
.ak-progress      { height: 6px; border-radius: 99px; background: var(--ak-border); overflow: hidden; }
.ak-progress-fill { height: 100%; border-radius: 99px; transition: width .6s ease; }

/* ── Heatmap Kalender ───────────────────────────────────── */
.heatmap-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
.hm-cell {
    aspect-ratio: 1;
    border-radius: 6px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    cursor: default;
    transition: transform .15s;
    position: relative;
}
.hm-cell:hover   { transform: scale(1.2); z-index: 2; }
.hm-cell .hm-day { font-size: .65rem; font-weight: 700; }
.hm-cell .hm-pct { font-size: .5rem;  opacity: .8; }

/* Warna intensitas heatmap */
.hm-0      { background: #f0e0e0; color: #7a4a4a; }
.hm-low    { background: #fde8b0; color: #7a5500; }
.hm-mid    { background: #f5a0a0; color: #5a0000; }
.hm-hi     { background: #810202; color: #fff;    }
.hm-wknd   { background: #fdfbfb; color: #c9a0a0; border: 1px dashed #f0e0e0; }
.hm-future { background: #fdf5f5; color: #c9a0a0; }

/* ── Status Pills ───────────────────────────────────────── */
.status-pill { display: inline-block; padding: 2px 10px; border-radius: 99px; font-size: .65rem; font-weight: 700; text-transform: uppercase; }
.pill-present { background: #d1fae5; color: #065f46; }
.pill-late    { background: #fef3c7; color: #92400e; }
.pill-excused { background: #fde8d0; color: #7a3500; }
.pill-sick    { background: #fce7e7; color: #810202; }
.pill-absent  { background: #fee2e2; color: #991b1b; }

/* ── Live Activity Feed ─────────────────────────────────── */
.feed-item              { display: flex; align-items: center; gap: .8rem; padding: .65rem 0; border-bottom: 1px solid var(--ak-border); }
.feed-item:last-child   { border-bottom: none; }
.feed-avatar            { width: 36px; height: 36px; border-radius: 50%; background: var(--ak-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .8rem; flex-shrink: 0; }
.feed-name              { font-size: .82rem; font-weight: 600; color: var(--ak-text); }
.feed-meta              { font-size: .7rem; color: var(--ak-muted); }

/* ── LIVE badge ─────────────────────────────────────────── */
.live-badge { background: #810202; color: #fff; font-size: .6rem; font-weight: 800; letter-spacing: 1px; padding: 2px 8px; border-radius: 99px; animation: livePulse 1.5s infinite; }
@keyframes livePulse { 0%,100%{opacity:1} 50%{opacity:.5} }

/* ── Judul section ──────────────────────────────────────── */
.sec-title { font-size: 1rem; font-weight: 700; color: var(--ak-text); margin: 0; }
.sec-sub   { font-size: .72rem; color: var(--ak-muted); }

/* ── Baris tabel jabatan ────────────────────────────────── */
.jab-row td { vertical-align: middle; padding: .6rem .8rem; font-size: .82rem; border-color: var(--ak-border) !important; color: var(--ak-text) !important; }
.jab-row td:first-child { font-weight: 600; }

.chart-wrap { position: relative; width: 100%; }

@media(max-width: 575px) {
    .kpi-value            { font-size: 1.5rem; }
    .heatmap-grid         { gap: 2px; }
    .hm-cell .hm-pct      { display: none; }
}
</style>
@endpush

{{-- ══════════════════ HEADER ══════════════════ --}}
@section('konten-header')
<div class="section-header border-0 bg-transparent p-0 mb-4"
     style="display: block !important; box-shadow: none !important;">
    <div class="card shadow-sm"
         style="border-radius: 15px; background: linear-gradient(135deg, #810202 0%, #5a0000 100%) !important; border: none; margin: 0 !important; overflow: hidden;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:.75rem;">
                <div>
                    <h3 class="mb-1 font-weight-bold" style="color:#fff !important; font-size:1.4rem; letter-spacing:-0.5px;">
                        <i class="fas fa-chart-line mr-2" style="color:#d4af37;"></i>Analitik Kehadiran
                    </h3>
                    <p class="mb-0" style="font-size:.75rem; color:rgba(255,255,255,0.75);">
                        {{ $today->isoFormat('dddd, D MMMM YYYY') }} &bull; Real-time monitoring
                    </p>
                </div>
                <div class="d-flex align-items-center" style="gap:.5rem; flex-wrap:wrap;">
                    <span class="live-badge">LIVE</span>
                    <span id="live-clock"
                          style="font-size:.88rem; font-weight:700; font-family:monospace; color:#d4af37;
                                 background:rgba(212,175,55,.15); border:1px solid rgba(212,175,55,.4);
                                 padding:4px 12px; border-radius:30px;">00:00:00</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- ══════════════════ KONTEN UTAMA ══════════════════ --}}
@section('konten-main')

{{-- KPI Cards --}}
<div class="row mb-4">
    @php
    $kpis = [
        [
            'label'     => 'Total Hadir',
            'value'     => $hadirCount,
            'total'     => $totalPegawai,
            'pct'       => $persenHadir,
            'icon'      => 'fa-user-check',
            'bg'        => 'linear-gradient(135deg, #810202 0%, #5a0000 100%)',
            'textColor' => '#ffffff',
        ],
        [
            'label'     => 'Izin / Cuti',
            'value'     => $izinCount,
            'total'     => $totalPegawai,
            'pct'       => $totalPegawai > 0 ? round($izinCount / $totalPegawai * 100, 1) : 0,
            'icon'      => 'fa-calendar-minus',
            'bg'        => 'linear-gradient(135deg, #fff 0%, #fdfbfb 100%)',
            'textColor' => '#810202',
        ],
        [
            'label'     => 'Sakit',
            'value'     => $sakitCount,
            'total'     => $totalPegawai,
            'pct'       => $totalPegawai > 0 ? round($sakitCount / $totalPegawai * 100, 1) : 0,
            'icon'      => 'fa-notes-medical',
            'bg'        => 'linear-gradient(135deg, #d4af37 0%, #b8860b 100%)',
            'textColor' => '#ffffff',
        ],
        [
            'label'     => 'Alpha',
            'value'     => $alphaCount,
            'total'     => $totalPegawai,
            'pct'       => $totalPegawai > 0 ? round($alphaCount / $totalPegawai * 100, 1) : 0,
            'icon'      => 'fa-user-times',
            'bg'        => 'linear-gradient(135deg, #fff 0%, #fdfbfb 100%)',
            'textColor' => '#810202',
        ],
        [
            'label'     => 'Total Pegawai',
            'value'     => $totalPegawai,
            'total'     => null,
            'pct'       => null,
            'icon'      => 'fa-users',
            'bg'        => 'linear-gradient(135deg, #810202 0%, #5a0000 100%)',
            'textColor' => '#ffffff',
        ],
    ];
    @endphp

    @foreach($kpis as $k)
    <div class="col-6 col-md-4 col-lg mb-3">
        <div class="card border-0 h-100"
             style="background: {{ $k['bg'] }}; color: {{ $k['textColor'] }};
                    border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);
                    transition: transform 0.3s ease;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value" id="kpi-{{ $loop->index }}"
                         style="color: {{ $k['textColor'] }} !important;">{{ $k['value'] }}</div>
                    <div class="kpi-label"
                         style="color: {{ $k['textColor'] }}; opacity: 0.85;">{{ $k['label'] }}</div>
                    @if($k['pct'] !== null)
                    <div class="kpi-pct"
                         style="color: {{ $k['textColor'] }}; opacity: 0.9;">{{ $k['pct'] }}%</div>
                    @endif
                </div>
                <div style="width: 50px; height: 50px; display: flex; justify-content: center;
                            align-items: center; background: rgba(255,255,255,0.2);
                            border-radius: 12px; color: {{ $k['textColor'] }}; font-size: 22px;">
                    <i class="fas {{ $k['icon'] }}"></i>
                </div>
            </div>
            @if($k['total'] !== null && $k['total'] > 0)
            <div class="px-4 pb-3">
                <div class="ak-progress" style="background: rgba(255,255,255,0.25);">
                    <div class="ak-progress-fill"
                         style="width:{{ $k['pct'] }}%; background: rgba(255,255,255,0.6);"></div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endforeach
</div>

{{-- Trend + Donut --}}
<div class="row mb-4">
    <div class="col-lg-8 mb-3">
        <div class="ak-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <p class="sec-title">Tren Kehadiran 14 Hari</p>
                    <p class="sec-sub mb-0">Hadir &middot; Izin+Sakit &middot; Alpha</p>
                </div>
            </div>
            <div class="chart-wrap" style="height:220px;"><canvas id="trendChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="ak-card p-3 h-100">
            <p class="sec-title mb-1">Status Hari Ini</p>
            <p class="sec-sub mb-3">Distribusi kehadiran</p>
            <div class="chart-wrap" style="height:170px;"><canvas id="donutChart"></canvas></div>
            <div class="mt-3" style="font-size:.75rem;">
                {{-- BUG FIX: warna legend diselaraskan dengan warna chart --}}
                @foreach([
                    ['Hadir',  '#810202', $hadirCount],
                    ['Izin',   '#d4af37', $izinCount],
                    ['Sakit',  '#b8860b', $sakitCount],
                    ['Alpha',  '#ef4444', $alphaCount],
                ] as $leg)
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span style="color:var(--ak-muted)">
                        <span style="display:inline-block; width:8px; height:8px; border-radius:50%;
                                     background:{{ $leg[1] }}; margin-right:6px;"></span>
                        {{ $leg[0] }}
                    </span>
                    <strong style="color:var(--ak-text)">{{ $leg[2] }}</strong>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Per Jabatan --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="ak-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <p class="sec-title">Kehadiran Per Jabatan</p>
                    <p class="sec-sub mb-0">Rekap status absensi berdasarkan jabatan/divisi</p>
                </div>
                <a href="{{ route('listAttendances') }}" class="btn btn-sm shadow-sm"
                   style="border-radius: 10px; font-weight: 600; font-size:.72rem;
                          background: linear-gradient(135deg, #810202 0%, #5a0000 100%);
                          color: #fff; border: none;">
                    <i class="fas fa-list mr-1"></i>Lihat Detail
                </a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr style="font-size:.7rem; text-transform:uppercase; color:#1a252f;
                                   border-color:var(--ak-border); background: #f8f2f2;">
                            <th style="border-color:var(--ak-border); padding: 12px 10px;">Jabatan / Divisi</th>
                            <th class="text-center" style="border-color:var(--ak-border); padding: 12px 10px;">Total</th>
                            <th class="text-center" style="border-color:var(--ak-border); padding: 12px 10px;">Hadir</th>
                            <th class="text-center" style="border-color:var(--ak-border); padding: 12px 10px;">Izin</th>
                            <th class="text-center" style="border-color:var(--ak-border); padding: 12px 10px;">Sakit</th>
                            <th class="text-center" style="border-color:var(--ak-border); padding: 12px 10px;">Alpha</th>
                            <th style="min-width:120px; border-color:var(--ak-border); padding: 12px 10px;">Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jabatanSummary as $jab)
                        <tr class="jab-row">
                            <td>{{ $jab['nama'] }}</td>
                            <td class="text-center">{{ $jab['total'] }}</td>
                            <td class="text-center"><span class="status-pill pill-present">{{ $jab['hadir'] }}</span></td>
                            <td class="text-center"><span class="status-pill pill-excused">{{ $jab['izin'] }}</span></td>
                            <td class="text-center"><span class="status-pill pill-sick">{{ $jab['sakit'] }}</span></td>
                            <td class="text-center"><span class="status-pill pill-absent">{{ $jab['alpha'] }}</span></td>
                            <td>
                                <div class="d-flex align-items-center" style="gap:.4rem;">
                                    <div class="ak-progress flex-grow-1">
                                        <div class="ak-progress-fill"
                                             style="width:{{ $jab['pct'] }}%; background:#810202;"></div>
                                    </div>
                                    <span style="font-size:.7rem; font-weight:700; color:#810202;
                                                 white-space:nowrap;">{{ $jab['pct'] }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4"
                                style="color:var(--ak-muted); font-size:.82rem;">Belum ada data jabatan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Heatmap + Monthly --}}
<div class="row mb-4">
    <div class="col-lg-7 mb-3">
        <div class="ak-card p-3 h-100">
            <p class="sec-title mb-1">Kalender Kehadiran &mdash; {{ \Carbon\Carbon::now()->isoFormat('MMMM YYYY') }}</p>
            <p class="sec-sub mb-3">Intensitas warna = % kehadiran per hari</p>
            {{-- Header nama hari --}}
            <div class="d-flex mb-2" style="gap:4px; font-size:.6rem; font-weight:600; color:var(--ak-muted);">
                @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $d)
                <div style="flex:1; text-align:center;">{{ $d }}</div>
                @endforeach
            </div>
            @php $firstDow = \Carbon\Carbon::now()->startOfMonth()->dayOfWeek; @endphp
            <div class="heatmap-grid">
                @for($blank = 0; $blank < $firstDow; $blank++)<div></div>@endfor
                @foreach($heatmapData as $day)
                    @php
                        if ($day['isWeekend'])                            $cls = 'hm-wknd';
                        elseif ($day['day'] > \Carbon\Carbon::now()->day) $cls = 'hm-future';
                        elseif ($day['pct'] == 0)                         $cls = 'hm-0';
                        elseif ($day['pct'] < 50)                         $cls = 'hm-low';
                        elseif ($day['pct'] < 80)                         $cls = 'hm-mid';
                        else                                               $cls = 'hm-hi';
                    @endphp
                    <div class="hm-cell {{ $cls }}"
                         title="{{ $day['day'] }}/{{ \Carbon\Carbon::now()->month }}: {{ $day['hadir'] }} hadir ({{ $day['pct'] < 0 ? 'weekend' : $day['pct'].'%' }})">
                        <span class="hm-day">{{ $day['day'] }}</span>
                        @if(!$day['isWeekend'] && $day['day'] <= \Carbon\Carbon::now()->day)
                        <span class="hm-pct">{{ $day['pct'] }}%</span>
                        @endif
                    </div>
                @endforeach
            </div>
            {{-- Legenda --}}
            <div class="d-flex align-items-center mt-3" style="gap:.5rem; font-size:.65rem; color:var(--ak-muted);">
                <span>Kurang</span>
                <div style="width:14px;height:10px;border-radius:3px;background:#f0e0e0;"></div>
                <div style="width:14px;height:10px;border-radius:3px;background:#fde8b0;"></div>
                <div style="width:14px;height:10px;border-radius:3px;background:#f5a0a0;"></div>
                <div style="width:14px;height:10px;border-radius:3px;background:#810202;"></div>
                <span>Penuh</span>
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-3">
        <div class="ak-card p-3 h-100">
            <p class="sec-title mb-1">Rekap 6 Bulan Terakhir</p>
            <p class="sec-sub mb-3">Total absensi per bulan</p>
            <div class="chart-wrap" style="height:230px;"><canvas id="monthlyChart"></canvas></div>
        </div>
    </div>
</div>

{{-- Hourly + Live Feed --}}
<div class="row mb-4">
    <div class="col-lg-5 mb-3">
        <div class="ak-card p-3 h-100">
            <p class="sec-title mb-1">Pola Kedatangan Hari Ini</p>
            <p class="sec-sub mb-3">Jumlah check-in per jam</p>
            <div class="chart-wrap" style="height:200px;"><canvas id="hourlyChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-7 mb-3">
        <div class="ak-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <p class="sec-title">Aktivitas Terbaru</p>
                    <p class="sec-sub mb-0">Update otomatis setiap 15 detik</p>
                </div>
                <span class="live-badge">LIVE</span>
            </div>
            <div id="liveActivityFeed" style="max-height:230px; overflow-y:auto;">
                @forelse($liveActivity as $a)
                <div class="feed-item">
                    <div class="feed-avatar">
                        {{ strtoupper(substr($a->pegawai->nama_pegawai ?? 'X', 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="feed-name">{{ $a->pegawai->nama_pegawai ?? '-' }}</div>
                        <div class="feed-meta">
                            {{ $a->pegawai->jabatan->jabatan ?? '-' }}
                            @if($a->waktu_masuk) &middot; Masuk {{ \Carbon\Carbon::parse($a->waktu_masuk)->format('H:i') }} @endif
                            @if($a->waktu_keluar) &middot; Keluar {{ \Carbon\Carbon::parse($a->waktu_keluar)->format('H:i') }} @endif
                        </div>
                    </div>
                    {{-- BUG FIX: gunakan accessor status_label untuk teks,
                         dan mapping slug agar class pill-* sesuai --}}
                    @php
                        $pillSlug = match($a->status) {
                            'Hadir'     => 'present',
                            'Terlambat' => 'late',
                            'Izin'      => 'excused',
                            'Sakit'     => 'sick',
                            default     => 'absent',
                        };
                    @endphp
                    <span class="status-pill pill-{{ $pillSlug }}">{{ $a->status_label }}</span>
                </div>
                @empty
                <p class="text-center py-4" style="font-size:.82rem; color:var(--ak-muted);">
                    Belum ada aktivitas hari ini
                </p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

{{-- ══════════════════ SCRIPTS ══════════════════ --}}
{{-- BUG FIX: @push('scripts') harus di LUAR @section, bukan di dalam --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ── Data dari Laravel ──────────────────────────────────────
const trendLabels  = @json(collect($trendData)->pluck('label'));
const trendHadir   = @json(collect($trendData)->pluck('hadir'));
const trendIzin    = @json(collect($trendData)->pluck('izin'));
const trendAlpha   = @json(collect($trendData)->pluck('alpha'));
const monthLabels  = @json(collect($monthlyRecap)->pluck('label'));
const monthHadir   = @json(collect($monthlyRecap)->pluck('hadir'));
const monthIzin    = @json(collect($monthlyRecap)->pluck('izin'));
const monthSakit   = @json(collect($monthlyRecap)->pluck('sakit'));
const monthAlpha   = @json(collect($monthlyRecap)->pluck('alpha'));
const hourlyRaw    = @json($hourlyData);
const hourlyLabels = Object.keys(hourlyRaw).map(h => h + ':00');
const hourlyValues = Object.values(hourlyRaw);
const donutData    = [
    @json($hadirCount),
    @json($izinCount),
    @json($sakitCount),
    @json($alphaCount)
];

// Warna tetap (tidak ada dark mode)
const GRID_COLOR = 'rgba(0,0,0,.05)';
const TICK_COLOR = '#7a4a4a';

Chart.defaults.font.family = 'Inter, sans-serif';

// ── Trend Chart ────────────────────────────────────────────
const trendChart = new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [
            {
                label: 'Hadir',
                data: trendHadir,
                borderColor: '#810202',
                backgroundColor: 'rgba(129,2,2,.12)',
                tension: .4, fill: true, pointRadius: 3, borderWidth: 2
            },
            {
                label: 'Izin+Sakit',
                data: trendIzin,
                borderColor: '#d4af37',
                backgroundColor: 'rgba(212,175,55,.08)',
                tension: .4, fill: false, pointRadius: 3, borderWidth: 2
            },
            {
                label: 'Alpha',
                data: trendAlpha,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,.08)',
                tension: .4, fill: false, pointRadius: 3, borderWidth: 2
            },
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: { boxWidth: 10, font: { size: 11 }, color: TICK_COLOR }
            },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 }, color: TICK_COLOR } },
            y: { beginAtZero: true, grid: { color: GRID_COLOR }, ticks: { font: { size: 10 }, color: TICK_COLOR } }
        }
    }
});

// ── Donut Chart ────────────────────────────────────────────
const donutChart = new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
        datasets: [{
            data: donutData,
            backgroundColor: ['#810202', '#d4af37', '#b8860b', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}` } }
        }
    }
});

// ── Monthly Chart ──────────────────────────────────────────
const monthlyChart = new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: monthLabels,
        datasets: [
            { label: 'Hadir', data: monthHadir, backgroundColor: '#810202', borderRadius: 4 },
            { label: 'Izin',  data: monthIzin,  backgroundColor: '#d4af37', borderRadius: 4 },
            { label: 'Sakit', data: monthSakit, backgroundColor: '#b8860b', borderRadius: 4 },
            { label: 'Alpha', data: monthAlpha, backgroundColor: '#ef4444', borderRadius: 4 },
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: { boxWidth: 10, font: { size: 10 }, color: TICK_COLOR }
            }
        },
        scales: {
            x: { stacked: true, grid: { display: false }, ticks: { font: { size: 10 }, color: TICK_COLOR } },
            y: { stacked: true, beginAtZero: true, grid: { color: GRID_COLOR }, ticks: { font: { size: 10 }, color: TICK_COLOR } }
        }
    }
});

// ── Hourly Chart ───────────────────────────────────────────
const hourlyChart = new Chart(document.getElementById('hourlyChart'), {
    type: 'bar',
    data: {
        labels: hourlyLabels,
        datasets: [{
            label: 'Check-in',
            data: hourlyValues,
            backgroundColor: 'rgba(129,2,2,.7)',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 }, color: TICK_COLOR } },
            y: {
                beginAtZero: true,
                grid: { color: GRID_COLOR },
                ticks: { font: { size: 10 }, color: TICK_COLOR, stepSize: 1 }
            }
        }
    }
});

// ── Live Clock ─────────────────────────────────────────────
setInterval(() => {
    const n = new Date();
    document.getElementById('live-clock').textContent =
        String(n.getHours()).padStart(2, '0') + ':' +
        String(n.getMinutes()).padStart(2, '0') + ':' +
        String(n.getSeconds()).padStart(2, '0');
}, 1000);

// ── AJAX Refresh — Live Activity Feed ─────────────────────
// BUG FIX: gunakan a.slug (bukan a.color) untuk class CSS pill-*
function refreshActivity() {
    fetch('{{ route("admin.analitik.live") }}')
        .then(r => r.json())
        .then(items => {
            if (!items.length) return;
            document.getElementById('liveActivityFeed').innerHTML = items.map(a => `
                <div class="feed-item">
                    <div class="feed-avatar">${a.nama.charAt(0).toUpperCase()}</div>
                    <div class="flex-grow-1">
                        <div class="feed-name">${a.nama}</div>
                        <div class="feed-meta">
                            ${a.jabatan}
                            ${a.jam_masuk  ? ' &middot; Masuk '  + a.jam_masuk  : ''}
                            ${a.jam_keluar ? ' &middot; Keluar ' + a.jam_keluar : ''}
                            &middot; ${a.waktu}
                        </div>
                    </div>
                    <span class="status-pill pill-${a.slug}">${a.status}</span>
                </div>
            `).join('');
        })
        .catch(() => {});
}

// ── AJAX Refresh — KPI Stats ──────────────────────────────
// kpi-0=Hadir, kpi-1=Izin, kpi-2=Sakit, kpi-3=Alpha, kpi-4=Total
function refreshStats() {
    fetch('{{ route("admin.analitik.stats") }}')
        .then(r => r.json())
        .then(d => {
            const vals = [d.hadir, d.izin, d.sakit, d.alpha, d.total];
            vals.forEach((v, i) => {
                const el = document.getElementById('kpi-' + i);
                if (el) el.textContent = v;
            });
        })
        .catch(() => {});
}

setInterval(refreshActivity, 15000);
setInterval(refreshStats,    30000);
</script>
@endpush
