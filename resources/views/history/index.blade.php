@extends('layouts.app')

@section('title', 'History')

@section('content')

<div class="page-title">Activity History</div>
<div class="page-sub">Lihat riwayat aktivitas dudukmu berdasarkan rentang waktu.</div>

<!-- FILTER BAR -->
<div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:24px;">
    <button onclick="loadHistory('')"     class="btn-primary"  id="btnAll">Semua</button>
    <button onclick="loadHistory('day')"  class="btn-outline"  id="btnDay">Hari Ini</button>
    <button onclick="loadHistory('week')" class="btn-outline"  id="btnWeek">Minggu Ini</button>
    <button onclick="loadHistory('month')" class="btn-outline" id="btnMonth">Bulan Ini</button>

    <div style="display:flex; gap:8px; align-items:center; margin-left:auto;">
        <input type="date" id="dateFilter" class="form-input" style="width:auto; padding:10px 16px; font-size:.85rem;">
        <button onclick="filterByDate()" class="btn-dark">
            <i class="fas fa-filter" style="margin-right:6px;"></i>Filter
        </button>
    </div>
</div>

<!-- SUMMARY -->
<div id="summaryBox" style="display:none; margin-bottom:20px;">
    <div class="summary-strip" id="summaryInner"></div>
</div>

<!-- TABLE -->
<div class="panel">
    <div class="panel-header">
        <span class="panel-title"><i class="fas fa-table" style="color:var(--blue); margin-right:8px;"></i>Data Aktivitas</span>
        <span class="badge badge-blue" id="rowCount">—</span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Aktivitas</th>
                <th>Durasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody id="historyTable"></tbody>
    </table>
</div>

<script>
const filterBtns = {
    '':      'btnAll',
    'day':   'btnDay',
    'week':  'btnWeek',
    'month': 'btnMonth',
};

function setActiveBtn(range) {
    Object.values(filterBtns).forEach(id => {
        const el = document.getElementById(id);
        if(el) { el.className = 'btn-outline'; }
    });
    const active = filterBtns[range];
    if(active) document.getElementById(active).className = 'btn-primary';
}

function getActivityBadge(activity) {
    const map = {
        'duduk':    ['badge-amber','🪑'],
        'berdiri':  ['badge-blue','🧍'],
        'berjalan': ['badge-green','🚶'],
        'berbaring':['badge-cyan','🛌'],
    };
    const [cls, emoji] = map[activity] || ['badge-blue','—'];
    return `<span class="badge ${cls}">${emoji} ${activity || '—'}</span>`;
}

async function loadHistory(range = '') {
    setActiveBtn(range);
    let url = '/history/data';
    if(range) url += '?range=' + range;
    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    renderTable(data);
}

async function filterByDate(){
    const date = document.getElementById('dateFilter').value;
    if(!date) return;
    const res = await fetch(`/history/data?date=${date}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    renderTable(data);
}

function renderTable(data){
    let html = '';
    let total = 0;
    let countSedentary = 0;

    if(!data.length){
        html = `<tr><td colspan="4" style="text-align:center; padding:60px; color:var(--gray);">
            <i class="fas fa-inbox" style="font-size:2rem; margin-bottom:12px; display:block; opacity:.4;"></i>
            Tidak ada data tersedia.
        </td></tr>`;
        document.getElementById('historyTable').innerHTML = html;
        document.getElementById('summaryBox').style.display = 'none';
        document.getElementById('rowCount').innerText = '0 data';
        return;
    }

    data.forEach(row => {
        const dur = parseInt(row.sitting_duration || 0);
        total += dur;
        if(row.activity === 'duduk' && dur >= {{ $threshold ?? 120 }}) countSedentary++;

        const statusHtml = (row.activity === 'duduk' && dur >= {{ $threshold ?? 120 }})
            ? '<span class="badge badge-red"><i class="fas fa-exclamation-circle"></i> Sedentary</span>'
            : '<span class="badge badge-green"><i class="fas fa-check-circle"></i> Aman</span>';

        html += `
        <tr>
            <td style="color:var(--gray);">${(row.timestamp ?? row.created_at ?? '').substring(0,16)}</td>
            <td>${getActivityBadge(row.activity)}</td>
            <td><span style="font-family:'Sora',sans-serif; font-weight:600;">${dur}</span> <span style="color:var(--gray); font-size:.8rem;">min</span></td>
            <td>${statusHtml}</td>
        </tr>`;
    });

    document.getElementById('historyTable').innerHTML = html;
    document.getElementById('rowCount').innerText = data.length + ' data';

    const avg = data.length ? (total / data.length).toFixed(1) : 0;

    document.getElementById('summaryBox').style.display = 'block';
    document.getElementById('summaryInner').innerHTML = `
        <div class="summary-item" style="flex:1; text-align:center;">
            <div class="s-val">${data.length}</div>
            <div class="s-lbl">Total Data</div>
        </div>
        <div style="width:1px; background:rgba(29,111,232,0.15);"></div>
        <div class="summary-item" style="flex:1; text-align:center;">
            <div class="s-val">${total} min</div>
            <div class="s-lbl">Total Duduk</div>
        </div>
        <div style="width:1px; background:rgba(29,111,232,0.15);"></div>
        <div class="summary-item" style="flex:1; text-align:center;">
            <div class="s-val">${avg} min</div>
            <div class="s-lbl">Rata-rata</div>
        </div>
        <div style="width:1px; background:rgba(29,111,232,0.15);"></div>
        <div class="summary-item" style="flex:1; text-align:center;">
            <div class="s-val" style="color:#e11d48;">${countSedentary}</div>
            <div class="s-lbl">Sedentary</div>
        </div>
    `;
}

loadHistory();
</script>

@endsection
