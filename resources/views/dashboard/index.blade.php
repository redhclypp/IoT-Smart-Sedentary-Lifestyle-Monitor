@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-title">Overview Real-time</div>
<div class="page-sub">Data sensor diperbarui setiap 3 detik secara otomatis.</div>

<!-- STAT CARDS -->
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:24px;">

    <div class="stat-card">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
            <div class="icon-box icon-box-blue"><i class="fas fa-running"></i></div>
            <span class="badge badge-blue">Live</span>
        </div>
        <div style="font-size:.78rem; color:var(--gray); margin-bottom:4px;">Aktivitas</div>
        <div id="activity" style="font-family:'Sora',sans-serif; font-size:1.2rem; font-weight:700; color:var(--dark);">—</div>
        <div id="emoji" style="font-size:1.6rem; margin-top:6px;">—</div>
    </div>

    <div class="stat-card">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
            <div class="icon-box icon-box-cyan"><i class="fas fa-clock"></i></div>
            <span class="badge badge-cyan" id="durationBadge">0 min</span>
        </div>
        <div style="font-size:.78rem; color:var(--gray); margin-bottom:4px;">Durasi</div>
        <div id="duration" style="font-family:'Sora',sans-serif; font-size:1.5rem; font-weight:800; color:var(--dark);">0 min</div>
    </div>

    <div class="stat-card">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
            <div class="icon-box icon-box-green" id="statusIconBox"><i class="fas fa-shield-alt"></i></div>
            <span id="statusBadge" class="badge badge-green">Aman</span>
        </div>
        <div style="font-size:.78rem; color:var(--gray); margin-bottom:4px;">Status</div>
        <div id="status" style="font-family:'Sora',sans-serif; font-size:1.2rem; font-weight:700; color:#16a34a;">Safe</div>
    </div>

    <div class="stat-card">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
            <div class="icon-box icon-box-amber"><i class="fas fa-microchip"></i></div>
            <span class="badge badge-amber">IoT</span>
        </div>
        <div style="font-size:.78rem; color:var(--gray); margin-bottom:4px;">Perangkat</div>
        <div id="device" style="font-family:'Sora',sans-serif; font-size:1.2rem; font-weight:700; color:var(--dark);">—</div>
    </div>

</div>

<!-- CHART + LOG -->
<div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">

    <div class="panel">
        <div class="panel-header">
            <span class="panel-title"><i class="fas fa-chart-line" style="color:var(--blue); margin-right:8px;"></i>Activity Trend</span>
            <span class="badge badge-blue" style="gap:5px;">
                <span style="width:6px;height:6px;border-radius:50%;background:var(--cyan);display:inline-block;"></span>
                Auto-refresh
            </span>
        </div>
        <div class="panel-body">
            <div style="height:280px; position:relative;">
                <canvas id="chart"></canvas>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <span class="panel-title"><i class="fas fa-list-ul" style="color:var(--blue); margin-right:8px;"></i>Activity Log</span>
        </div>
        <div class="panel-body" style="padding:0;">
            <ul id="logList" style="list-style:none; margin:0; padding:0;"></ul>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    let chart;

    function getEmoji(a){
        if(!a) return '—';
        if(a==='duduk') return '🪑';
        if(a==='berdiri') return '🧍';
        if(a==='berjalan') return '🚶';
        if(a==='berbaring') return '🛌';
        return '—';
    }

    function loadData(){
        fetch('/dashboard-data')
        .then(res=>res.json())
        .then(data=>{
            if(!data.length) return;
            let latest = data[0];

            document.getElementById('activity').innerText = latest.activity ?? '—';
            document.getElementById('emoji').innerText = getEmoji(latest.activity);
            document.getElementById('duration').innerText = latest.sitting_duration + ' min';
            document.getElementById('durationBadge').innerText = latest.sitting_duration + ' min';
            document.getElementById('device').innerText = 'Device ' + latest.device_id;

            const isSedentary = latest.activity === 'duduk' && latest.sitting_duration >= {{ $threshold }};
            const statusEl = document.getElementById('status');
            const statusBadge = document.getElementById('statusBadge');
            const statusBox = document.getElementById('statusIconBox');

            if(isSedentary){
                statusEl.innerText = 'Sedentary';
                statusEl.style.color = '#e11d48';
                statusBadge.className = 'badge badge-red';
                statusBadge.innerText = 'Peringatan';
                statusBox.className = 'icon-box icon-box-red';
                statusBox.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
            } else {
                statusEl.innerText = 'Safe';
                statusEl.style.color = '#16a34a';
                statusBadge.className = 'badge badge-green';
                statusBadge.innerText = 'Aman';
                statusBox.className = 'icon-box icon-box-green';
                statusBox.innerHTML = '<i class="fas fa-shield-alt"></i>';
            }

            updateChart(latest.activity);
            updateLog(data);
        });
    }

    function updateChart(activity){
        if(!chart){
            chart = new Chart(document.getElementById('chart'),{
                type:'line',
                data:{
                    labels:[],
                    datasets:[{
                        data:[],
                        borderWidth:2.5,
                        tension:0.45,
                        borderColor: '#1D6FE8',
                        backgroundColor: 'rgba(29,111,232,0.08)',
                        fill: true,
                        pointBackgroundColor: '#00C6D7',
                        pointRadius: 4,
                        pointBorderColor: 'white',
                        pointBorderWidth: 2,
                    }]
                },
                options:{
                    plugins:{legend:{display:false}},
                    scales:{
                        x:{display:false},
                        y:{
                            display:true,
                            min:0, max:5,
                            ticks:{
                                callback: v => ['','Berbaring','Berdiri','Berjalan','Duduk',''][v] || '',
                                font:{ size:10 },
                                color: '#6B7A99'
                            },
                            grid:{ color:'rgba(29,111,232,0.06)' },
                            border:{ display:false }
                        }
                    },
                    animation:{ duration:400 }
                }
            });
        }

        let val = 0;
        if(activity==='berbaring') val=1;
        if(activity==='berdiri') val=2;
        if(activity==='berjalan') val=3;
        if(activity==='duduk') val=4;

        chart.data.labels.push('');
        chart.data.datasets[0].data.push(val);

        if(chart.data.labels.length > 14){
            chart.data.labels.shift();
            chart.data.datasets[0].data.shift();
        }
        chart.update();
    }

    function updateLog(data){
        let html='';
        data.slice(0,6).forEach((d,i)=>{
            const isFirst = i === 0;
            html+=`
            <li style="display:flex; align-items:center; justify-content:space-between; padding:13px 24px; border-bottom:1px solid rgba(29,111,232,0.05); ${isFirst ? 'background:rgba(29,111,232,0.03);' : ''}">
                <div style="display:flex; align-items:center; gap:10px;">
                    <span style="font-size:1.1rem;">${getEmoji(d.activity)}</span>
                    <span style="font-size:.875rem; font-weight:500; color:var(--dark); text-transform:capitalize;">${d.activity ?? '—'}</span>
                </div>
                <span style="font-size:.72rem; color:var(--gray);">${(d.timestamp ?? d.created_at ?? '').substring(0,16)}</span>
            </li>
            `;
        });
        document.getElementById('logList').innerHTML = html || '<li style="text-align:center; padding:40px 24px; color:var(--gray); font-size:.875rem;">Menunggu data sensor...</li>';
    }

    setInterval(loadData, 3000);
    loadData();
</script>

@endsection
