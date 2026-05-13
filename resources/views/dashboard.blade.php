@extends('layouts.app')

@php
    $catColorMap = [
        'Edukasi'    => ['bg' => 'rgba(244, 63, 94, 0.1)',  'text' => '#f43f5e', 'hex' => '#f43f5e'],
        'Aksesoris'  => ['bg' => 'rgba(245, 158, 11, 0.1)', 'text' => '#f59e0b', 'hex' => '#f59e0b'],
        'ATK'        => ['bg' => 'rgba(14, 165, 233, 0.1)', 'text' => '#0ea5e9', 'hex' => '#0ea5e9'],
        'Elektronik' => ['bg' => 'rgba(16, 185, 129, 0.1)', 'text' => '#10b981', 'hex' => '#10b981'],
        'Lain-lain'  => ['bg' => 'rgba(139, 92, 246, 0.1)', 'text' => '#8b5cf6', 'hex' => '#8b5cf6'],
    ];
    $defaultColor = ['bg' => 'rgba(107, 114, 128, 0.1)', 'text' => '#9ca3af', 'hex' => '#9ca3af'];
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

{{-- ═══════ PAGE HEADER ═══════ --}}
<div class="page-header rise d1">
    <div>
        <h1>Dashboard Overview</h1>
        <p>Selamat datang kembali, Dimas — berikut ringkasan penjualan Anda.</p>
    </div>
</div>

{{-- ═══════ STAT TILES ═══════ --}}
<div class="bento-stats">
    <div class="stat-tile indigo rise d2">
        <div class="st-top">
            <div class="st-icon"><i class="fas fa-coins"></i></div>
        </div>
        <div class="st-label">Total Penjualan</div>
        <div class="st-value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
    </div>
    <div class="stat-tile emerald rise d3">
        <div class="st-top">
            <div class="st-icon"><i class="fas fa-receipt"></i></div>
        </div>
        <div class="st-label">Total Transaksi</div>
        <div class="st-value">{{ number_format($totalTransaksi) }}</div>
    </div>
    <div class="stat-tile amber rise d4">
        <div class="st-top">
            <div class="st-icon"><i class="fas fa-box-open"></i></div>
        </div>
        <div class="st-label">Total Produk</div>
        <div class="st-value">{{ number_format($totalProduk) }}</div>
    </div>
    <div class="stat-tile rose rise d5">
        <div class="st-top">
            <div class="st-icon"><i class="fas fa-tags"></i></div>
        </div>
        <div class="st-label">Total Kategori</div>
        <div class="st-value">{{ number_format($totalKategori) }}</div>
    </div>
</div>

{{-- ═══════ INSIGHT STRIP ═══════ --}}
<div class="insight-strip rise d5">
    <div class="insight-pill">
        <div class="ip-icon" style="background:var(--accent-subtle);color:var(--accent-light)"><i class="fas fa-trophy"></i></div>
        <div>
            <div class="ip-label">Produk Terlaris</div>
            <div class="ip-value">{{ $produkTerlaris->produk ?? 'N/A' }}</div>
            <div class="ip-sub">{{ $produkTerlaris->total_terjual ?? 0 }} unit terjual</div>
        </div>
    </div>
    <div class="insight-pill">
        <div class="ip-icon" style="background:var(--emerald-subtle);color:var(--emerald)"><i class="fas fa-calendar-star"></i></div>
        <div>
            <div class="ip-label">Bulan Terbaik</div>
            <div class="ip-value">{{ $bulanTerbaik->bulan ?? 'N/A' }}</div>
            <div class="ip-sub">Revenue tertinggi</div>
        </div>
    </div>
    <div class="insight-pill">
        <div class="ip-icon" style="background:var(--amber-subtle);color:var(--amber)"><i class="fas fa-crown"></i></div>
        <div>
            <div class="ip-label">Kategori Dominan</div>
            <div class="ip-value">{{ $kategoriDominan->kategori ?? 'N/A' }}</div>
            <div class="ip-sub">Transaksi terbanyak</div>
        </div>
    </div>
</div>

{{-- ═══════ BENTO CHART GRID ═══════ --}}
<div class="bento-main rise d6">
    <div class="card span-2 card-line-chart">
        <div class="card-head">
            <h3><i class="fas fa-chart-line" style="color:var(--accent)"></i> Tren Penjualan</h3>
            <span class="card-tag" style="background:var(--accent-subtle);color:var(--accent-light)">Line</span>
        </div>
        <div class="card-body"><canvas id="lineChart"></canvas></div>
    </div>
    <div class="card card-pie-chart">
        <div class="card-head">
            <h3><i class="fas fa-chart-pie" style="color:var(--rose)"></i> Kategori</h3>
            <span class="card-tag" style="background:var(--rose-subtle);color:var(--rose)">Donut</span>
        </div>
        <div class="card-body"><canvas id="pieChart"></canvas></div>
    </div>
    <div class="card span-2 card-bar-product">
        <div class="card-head">
            <h3><i class="fas fa-chart-bar" style="color:var(--emerald)"></i> Penjualan per Produk</h3>
            <span class="card-tag" style="background:var(--emerald-subtle);color:var(--emerald)">Bar</span>
        </div>
        <div class="card-body"><canvas id="barChartProduct"></canvas></div>
    </div>
    <div class="card card-bar-category">
        <div class="card-head">
            <h3><i class="fas fa-chart-bar" style="color:var(--violet)"></i> Revenue Kategori</h3>
            <span class="card-tag" style="background:rgba(139,92,246,.1);color:var(--violet)">Bar</span>
        </div>
        <div class="card-body"><canvas id="barChartCategory"></canvas></div>
    </div>
</div>

{{-- ═══════ SUMMARY TABLES ═══════ --}}
<div class="tables-row rise d7">
    <div class="card">
        <div class="card-head">
            <h3><i class="fas fa-calendar-week" style="color:var(--sky)"></i> Penjualan Mingguan</h3>
        </div>
        <div class="tbl-scroll">
            <table class="dtbl" id="tableWeekly">
                <thead>
                    <tr>
                        <th onclick="sortTable('tableWeekly', 0)">Minggu <i class="fas fa-sort"></i></th>
                        <th onclick="sortTable('tableWeekly', 1)">Produk <i class="fas fa-sort"></i></th>
                        <th onclick="sortTable('tableWeekly', 2)">Qty <i class="fas fa-sort"></i></th>
                        <th onclick="sortTable('tableWeekly', 3)">Revenue <i class="fas fa-sort"></i></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($penjualanMingguan ?? [] as $row)
                <tr>
                    <td>{{ $row->minggu }}</td>
                    <td class="fw">{{ $row->produk }}</td>
                    <td>{{ $row->qty_terjual }}</td>
                    <td class="money">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="empty-msg">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-head">
            <h3><i class="fas fa-calendar-days" style="color:var(--violet)"></i> Kategori Bulanan</h3>
        </div>
        <div class="tbl-scroll">
            <table class="dtbl" id="tableMonthly">
                <thead>
                    <tr>
                        <th onclick="sortTable('tableMonthly', 0)">Bulan <i class="fas fa-sort"></i></th>
                        <th onclick="sortTable('tableMonthly', 1)">Kategori <i class="fas fa-sort"></i></th>
                        <th onclick="sortTable('tableMonthly', 2)">Qty <i class="fas fa-sort"></i></th>
                        <th onclick="sortTable('tableMonthly', 3)">Revenue <i class="fas fa-sort"></i></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($kategoriPerBulan ?? [] as $row)
                @php $c = $catColorMap[$row->kategori] ?? $defaultColor; @endphp
                <tr>
                    <td>{{ $row->bulan }}</td>
                    <td><span class="cat-badge" style="background:{{ $c['bg'] }}; color:{{ $c['text'] }}">{{ $row->kategori }}</span></td>
                    <td>{{ $row->qty_terjual }}</td>
                    <td class="money">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="empty-msg">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ═══════ DETAIL TABLE ═══════ --}}
@php
function sortUrl($k,$s,$d){$dir=($s===$k&&$d==='asc')?'desc':'asc';return request()->fullUrlWithQuery(['sort'=>$k,'direction'=>$dir]);}
function sortIcon($k,$s,$d){if($s!==$k)return'<i class="fas fa-sort" style="opacity:.25;font-size:9px"></i>';return $d==='asc'?'<i class="fas fa-sort-up" style="color:var(--accent-light);font-size:9px"></i>':'<i class="fas fa-sort-down" style="color:var(--accent-light);font-size:9px"></i>';}
@endphp

<div class="card detail-section rise d8" id="detail-data">
    <div class="card-head">
        <h3><i class="fas fa-database" style="color:var(--accent)"></i> Detail Data Penjualan</h3>
        <span style="font-size:12px;color:var(--text-muted)">{{ count($tabelPenjualan ?? []) }} records</span>
    </div>
    <div class="detail-scroll">
        <table class="detail-tbl" id="tableDetail">
            <thead><tr>
                <th style="width:45px;text-align:center" onclick="sortTable('tableDetail', 0)">No <i class="fas fa-sort"></i></th>
                <th onclick="sortTable('tableDetail', 1)">ID <i class="fas fa-sort"></i></th>
                <th onclick="sortTable('tableDetail', 2)">Tanggal <i class="fas fa-sort"></i></th>
                <th onclick="sortTable('tableDetail', 3)">Produk <i class="fas fa-sort"></i></th>
                <th onclick="sortTable('tableDetail', 4)">Kategori <i class="fas fa-sort"></i></th>
                <th onclick="sortTable('tableDetail', 5)">Jumlah <i class="fas fa-sort"></i></th>
                <th onclick="sortTable('tableDetail', 6)">Harga <i class="fas fa-sort"></i></th>
                <th onclick="sortTable('tableDetail', 7)">Total <i class="fas fa-sort"></i></th>
            </tr></thead>
            <tbody>
            @forelse($tabelPenjualan ?? [] as $row)
            <tr>
                <td class="rn" style="text-align:center">{{ $loop->iteration }}</td>
                <td class="rid">#{{ $row->id }}</td>
                <td>{{ $row->tanggal ?? '-' }}</td>
                <td class="fw">{{ $row->produk ?? 'N/A' }}</td>
                @php $c = $catColorMap[$row->kategori] ?? $defaultColor; @endphp
                <td><span class="cat-badge" style="background:{{ $c['bg'] }}; color:{{ $c['text'] }}">{{ $row->kategori ?? 'N/A' }}</span></td>
                <td>{{ $row->jumlah ?? 0 }}</td>
                <td>Rp {{ number_format($row->harga ?? 0,0,',','.') }}</td>
                <td class="money">Rp {{ number_format($row->total ?? 0,0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-msg">Belum ada data. Silakan import file Excel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const C={indigo:'#6366f1',violet:'#8b5cf6',emerald:'#10b981',amber:'#f59e0b',rose:'#f43f5e',sky:'#0ea5e9',teal:'#14b8a6',pink:'#ec4899'};

if (typeof ChartDataLabels !== 'undefined') {
    Chart.register(ChartDataLabels);
}

const getThemeColors = () => {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    return {
        text: isDark ? '#8892b0' : '#475569',
        border: isDark ? 'rgba(255,255,255,.03)' : 'rgba(0,0,0,.05)',
        grid: isDark ? 'rgba(255,255,255,.04)' : 'rgba(0,0,0,.05)'
    };
};

const updateChartDefaults = () => {
    const colors = getThemeColors();
    Chart.defaults.color = colors.text;
    Chart.defaults.borderColor = colors.border;
};

updateChartDefaults();
Chart.defaults.font.family="'Plus Jakarta Sans',sans-serif";
Chart.defaults.font.size=11;
Chart.defaults.plugins.legend.labels.usePointStyle=true;
Chart.defaults.plugins.legend.labels.pointStyle='circle';
Chart.defaults.plugins.legend.labels.padding=14;

// Default datalabels config
Chart.defaults.plugins.datalabels = {
    color: '#ffffff',
    font: { family: "'Plus Jakarta Sans',sans-serif", weight: 'bold', size: 10 },
    display: false // only enable per-chart explicitly
};

const trenData=@json($trenPenjualan??[]);
const produkData=@json($penjualanProduk??[]);
const kategoriRevData=@json($kategoriBulanan??[]);
const pieData=@json($persentaseKategori??[]);
const catColors=@json($catColorMap);
const defColor=@json($defaultColor);

const getCatColor = (cat) => (catColors[cat] || defColor).hex;

const charts = [];

// --- FORMATTER FUNCTIONS ---
const nFormatter = num => num >= 1e6 ? (num/1e6).toFixed(1).replace(/\.0$/,'')+'M' : num >= 1e3 ? (num/1e3).toFixed(1).replace(/\.0$/,'')+'K' : num;

// 1. Line Chart (Tren Penjualan)
charts.push(new Chart(document.getElementById('lineChart'),{
    type:'line',
    data:{
        labels:trenData.map(d=>d.bulan),
        datasets:[{
            label:'Revenue',
            data:trenData.map(d=>d.revenue),
            borderColor:C.indigo,
            backgroundColor:ctx=>{
                const g=ctx.chart.ctx.createLinearGradient(0,0,0,240);
                g.addColorStop(0,'rgba(99,102,241,.25)');
                g.addColorStop(1,'rgba(99,102,241,0)');
                return g;
            },
            borderWidth:2.5,
            fill:true,
            tension:.4,
            pointRadius:4,
            pointBackgroundColor:C.indigo,
            pointBorderColor:() => document.documentElement.getAttribute('data-theme') === 'dark' ? '#0c0f1a' : '#ffffff',
            pointBorderWidth:2,
            pointHoverRadius:6
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{
            legend:{display:false},
            datalabels:{display:false},
            tooltip:{
                callbacks:{
                    label: ctx => ' Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw)
                }
            }
        },
        scales:{
            x:{grid:{display:false}},
            y:{
                grid:{color:() => getThemeColors().grid, drawBorder:false},
                ticks:{ callback: value => 'Rp ' + nFormatter(value) }
            }
        }
    }
}));

// 2. Bar Chart (Penjualan per Produk)
charts.push(new Chart(document.getElementById('barChartProduct'),{
    type:'bar',
    data:{
        labels:produkData.map(d=>d.produk),
        datasets:[{
            label:'Terjual',
            data:produkData.map(d=>d.total_terjual),
            backgroundColor:ctx=>getCatColor(produkData[ctx.dataIndex].kategori),
            borderRadius:6,
            borderSkipped:false,
            barPercentage:.6
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{
            legend:{display:false},
            datalabels:{
                display:true,
                anchor:'end',
                align:'end',
                offset:4,
                color: c => getCatColor(produkData[c.dataIndex].kategori),
                formatter: value => value
            }
        },
        layout: { padding: { top: 20 } },
        scales:{
            x:{grid:{display:false}, ticks:{font:{size:10}}},
            y:{
                grid:{color:() => getThemeColors().grid, drawBorder:false},
                beginAtZero:true
            }
        }
    }
}));

// 3. Horizontal Bar Chart (Revenue Kategori)
charts.push(new Chart(document.getElementById('barChartCategory'),{
    type:'bar',
    data:{
        labels:kategoriRevData.map(d=>d.kategori),
        datasets:[{
            label:'Revenue',
            data:kategoriRevData.map(d=>d.revenue),
            backgroundColor:kategoriRevData.map(d=>getCatColor(d.kategori)),
            borderRadius:6,
            borderSkipped:false,
            barPercentage:.6
        }]
    },
    options:{
        indexAxis:'y',
        responsive:true,
        maintainAspectRatio:false,
        plugins:{
            legend:{display:false},
            datalabels:{
                display:true,
                anchor:'end',
                align:'end',
                offset:6,
                color:() => getThemeColors().text,
                formatter: value => nFormatter(value)
            },
            tooltip:{
                callbacks:{
                    label: ctx => ' Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw)
                }
            }
        },
        layout: { padding: { right: 35 } },
        scales:{
            x:{
                grid:{color:() => getThemeColors().grid, drawBorder:false},
                ticks:{ callback: value => nFormatter(value) }
            },
            y:{grid:{display:false}}
        }
    }
}));

// 4. Pie Chart (Kategori)
charts.push(new Chart(document.getElementById('pieChart'),{
    type:'doughnut',
    data:{
        labels:pieData.map(d=>d.kategori),
        datasets:[{
            data:pieData.map(d=>d.jumlah_transaksi),
            backgroundColor:pieData.map(d=>getCatColor(d.kategori)),
            borderWidth:1,
            borderColor:() => document.documentElement.getAttribute('data-theme') === 'dark' ? '#0c0f1a' : '#ffffff',
            hoverOffset:6
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        cutout:'70%',
        layout: {
            padding: {
                top: 10,
                bottom: 5,
                left: 10,
                right: 10
            }
        },
        plugins:{
            legend:{
                position:'bottom',
                labels:{
                    padding:20, 
                    font:{size:11, weight: '500'}, 
                    usePointStyle:true,
                    color: () => getThemeColors().text
                }
            },
            datalabels:{
                display:true,
                color:'#ffffff',
                font: { weight: 'bold', size: 11 },
                textStrokeColor: 'rgba(0, 0, 0, 0.6)',
                textStrokeWidth: 3,
                formatter: (value, ctx) => {
                    let total = ctx.dataset.data.reduce((a,b)=>a+b,0);
                    let pct = Math.round((value/total)*100);
                    return pct > 8 ? pct + '%' : '';
                }
            }
        }
    }
}));

// Listen for theme changes
window.addEventListener('theme-changed', () => {
    updateChartDefaults();
    charts.forEach(chart => {
        chart.update();
    });
});

// --- TABLE SORTING LOGIC ---
function sortTable(tableId, colIdx) {
    const table = document.getElementById(tableId);
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    if (rows.length <= 1 && rows[0].classList.contains('empty-msg')) return;

    const isAsc = table.dataset.sortCol == colIdx && table.dataset.sortDir === 'asc';
    const direction = isAsc ? -1 : 1;

    rows.sort((a, b) => {
        let valA = a.cells[colIdx].innerText.trim();
        let valB = b.cells[colIdx].innerText.trim();

        // Convert currency/number strings to numbers for proper sorting
        const cleanVal = (v) => {
            if (v.includes('Rp')) return parseFloat(v.replace(/[^0-9]/g, ''));
            if (!isNaN(v) && v !== '') return parseFloat(v);
            return v.toLowerCase();
        };

        valA = cleanVal(valA);
        valB = cleanVal(valB);

        if (valA < valB) return -1 * direction;
        if (valA > valB) return 1 * direction;
        return 0;
    });

    // Reset icons
    table.querySelectorAll('thead th i').forEach(i => {
        i.className = 'fas fa-sort';
        i.style.opacity = '0.4';
    });
    
    // Set active icon
    const activeIcon = table.querySelectorAll('thead th')[colIdx].querySelector('i');
    activeIcon.className = isAsc ? 'fas fa-sort-down' : 'fas fa-sort-up';
    activeIcon.style.opacity = '1';
    activeIcon.style.color = 'var(--accent-light)';

    table.dataset.sortCol = colIdx;
    table.dataset.sortDir = isAsc ? 'desc' : 'asc';

    rows.forEach(row => tbody.appendChild(row));
}
</script>
@endpush