@extends('layouts.app')

@section('title', 'Prediksi Limbah')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --teal        : #0D9488;
    --teal-dark   : #0F766E;
    --teal-light  : #CCFBF1;
    --orange      : #EA580C;
    --red         : #EF4444;
    --green       : #16A34A;
    --bg          : #F5F5F5;
    --card-bg     : #FFFFFF;
    --border      : #E5E7EB;
    --muted       : #9CA3AF;
    --text        : #111827;
    --text-sub    : #6B7280;
    --font        : 'Poppins', sans-serif;
    --radius      : 12px;
    --shadow      : 0 1px 4px rgba(0,0,0,.07);
}

.pred-wrap { display:flex; min-height:100vh; background:var(--bg); font-family:var(--font); }
.pred-main { flex:1; padding:2rem 2.5rem; overflow-y:auto; }

/* PAGE HEADER */
.page-header      { margin-bottom:2rem; }
.page-header h2   { font-size:2rem; font-weight:800; color:var(--teal-dark); margin:0 0 .35rem; line-height:1.15; }
.page-header h2 span { color:var(--orange); }
.page-header p    { font-size:.9rem; color:var(--text-sub); margin:0; }

/* SECTION TITLE */
.section-title {
    font-size:.68rem; font-weight:700; text-transform:uppercase;
    letter-spacing:.12em; color:var(--muted); margin:2rem 0 .85rem;
}

/* CARD */
.pred-card {
    background:var(--card-bg); border-radius:var(--radius);
    padding:1.5rem; box-shadow:var(--shadow);
    border:1px solid var(--border); margin-bottom:1rem;
}

/* INPUT GRID */
.input-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.1rem; }
@media(max-width:900px){ .input-grid{ grid-template-columns:1fr 1fr; } }
@media(max-width:600px){ .input-grid{ grid-template-columns:1fr; } }
.field label { display:block; font-size:.78rem; font-weight:600; color:var(--text); margin-bottom:.4rem; }
.field input {
    width:100%; padding:.62rem 1rem; border:1.5px solid var(--border);
    border-radius:8px; font-size:.875rem; font-family:var(--font);
    color:var(--text); background:#FAFAFA; transition:border-color .2s; box-sizing:border-box;
}
.field input:focus { outline:none; border-color:var(--teal); background:#fff; }
.field .hint { font-size:.7rem; color:var(--muted); margin-top:.3rem; }

/* BUTTON */
.btn-run {
    width:100%; padding:.75rem 1.5rem; background:var(--orange);
    color:#fff; border:none; border-radius:8px; font-size:.9rem;
    font-weight:700; font-family:var(--font); cursor:pointer;
    transition:background .2s, transform .1s; margin-top:1.6rem;
}
.btn-run:hover   { background:#EA6C0A; }
.btn-run:active  { transform:scale(.98); }
.btn-run:disabled{ opacity:.6; cursor:not-allowed; }

/* LOADING */
.pred-loading {
    display:none; align-items:center; gap:.75rem; margin-top:1rem;
    padding:.75rem 1rem; background:#F0FDF4; border-radius:8px;
    font-size:.85rem; color:var(--green); font-weight:500;
}
.pred-loading.show { display:flex; }
.spinner {
    width:18px; height:18px; border:2.5px solid var(--teal-light);
    border-top-color:var(--teal); border-radius:50%;
    animation:spin .7s linear infinite; flex-shrink:0;
}
@keyframes spin{ to{ transform:rotate(360deg); } }

/* STATS */
.stats-grid {
    display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:1rem;
}
@media(max-width:900px){ .stats-grid{ grid-template-columns:1fr 1fr; } }
@media(max-width:500px){ .stats-grid{ grid-template-columns:1fr; } }

.stat {
    background:var(--card-bg); border-radius:var(--radius);
    padding:1.35rem 1.5rem; box-shadow:var(--shadow);
    border:1px solid var(--border); border-left:5px solid var(--border);
    transition:border-left-color .3s; min-height:120px; box-sizing:border-box;
}
.stat.hl-teal   { border-left-color:var(--teal); }
.stat.hl-orange { border-left-color:var(--orange); }
.stat.hl-red    { border-left-color:var(--red); }
.stat.hl-green  { border-left-color:var(--green); }
.stat-label { font-size:.68rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.07em; margin-bottom:.4rem; }
.stat-val   { font-size:1.75rem; font-weight:800; color:var(--text); line-height:1.1; margin-bottom:.3rem; }
.stat.hl-teal   .stat-val { color:var(--teal); }
.stat.hl-orange .stat-val { color:var(--orange); }
.stat.hl-red    .stat-val { color:var(--red); }
.stat.hl-green  .stat-val { color:var(--green); }
.stat-unit { font-size:.72rem; color:var(--muted); }

/* BADGE */
.badge { display:inline-flex; align-items:center; gap:.3rem; padding:.25rem .75rem; border-radius:99px; font-size:.68rem; font-weight:700; }
.badge-normal  { background:#DCFCE7; color:#15803D; }
.badge-anomali { background:#FEE2E2; color:#DC2626; }

/* REKOMENDASI */
.rek-card { border-radius:var(--radius); padding:1.5rem; margin-bottom:1rem; border:2px solid transparent; display:none; animation:fadeUp .4s ease; }
.rek-card.show          { display:block; }
.rek-card.sev-normal    { border-color:#16A34A; background:#F0FDF4; }
.rek-card.sev-ringan    { border-color:#F59E0B; background:#FFFBEB; }
.rek-card.sev-sedang    { border-color:#EF4444; background:#FFF5F5; }
.rek-card.sev-berat     { border-color:#7C3AED; background:#FAF5FF; }
.rek-card.sev-peringatan{ border-color:#3B82F6; background:#EFF6FF; }
.rek-header  { display:flex; align-items:center; gap:.85rem; margin-bottom:1rem; }
.rek-emoji   { font-size:2rem; line-height:1; }
.rek-title   { font-size:1rem; font-weight:700; color:#111; margin:0 0 .2rem; }
.rek-badge   { display:inline-block; padding:.2rem .7rem; border-radius:99px; font-size:.7rem; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
.badge-normal     { background:#DCFCE7; color:#15803D; }
.badge-ringan     { background:#FEF3C7; color:#92400E; }
.badge-sedang     { background:#FEE2E2; color:#991B1B; }
.badge-berat      { background:#EDE9FE; color:#4C1D95; }
.badge-peringatan { background:#DBEAFE; color:#1E40AF; }
.rek-tindakan {
    font-size:.875rem; color:#374151; line-height:1.7; margin-bottom:1.1rem;
    padding:.75rem 1rem; background:rgba(0,0,0,.04); border-radius:8px; border-left:3px solid #9CA3AF;
}
.sev-ringan    .rek-tindakan { border-left-color:#F59E0B; }
.sev-sedang    .rek-tindakan { border-left-color:#EF4444; }
.sev-berat     .rek-tindakan { border-left-color:#7C3AED; }
.sev-peringatan .rek-tindakan{ border-left-color:#3B82F6; }
.rek-sub-title { font-size:.73rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#6B7280; margin-bottom:.65rem; }
.rek-grid      { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
@media(max-width:700px){ .rek-grid{ grid-template-columns:1fr; } }
.kimia-item,.infra-item { display:flex; align-items:flex-start; gap:.75rem; padding:.65rem .9rem; background:#fff; border-radius:8px; border:1px solid #E5E7EB; margin-bottom:.5rem; box-shadow:0 1px 3px rgba(0,0,0,.05); }
.kimia-icon,.infra-icon { font-size:1.2rem; flex-shrink:0; margin-top:.05rem; }
.kimia-nama,.infra-nama { font-size:.82rem; font-weight:700; color:#111; }
.kimia-dosis            { font-size:.78rem; color:#059669; font-weight:600; margin:.1rem 0; }
.kimia-lokasi           { font-size:.73rem; color:#9CA3AF; }
.kimia-alasan,.infra-tindakan { font-size:.73rem; color:#6B7280; font-style:italic; margin-top:.15rem; line-height:1.5; }

/* WEEKDAY */
.weekday-grid { display:grid; grid-template-columns:repeat(7,1fr); gap:.75rem; margin-bottom:1rem; }
@media(max-width:900px){ .weekday-grid{ grid-template-columns:repeat(4,1fr); } }
@media(max-width:500px){ .weekday-grid{ grid-template-columns:repeat(2,1fr); } }
.weekday-card { background:var(--card-bg); border-radius:var(--radius); padding:1rem .75rem; text-align:center; border:1px solid var(--border); box-shadow:var(--shadow); transition:transform .2s,box-shadow .2s; }
.weekday-card:hover { transform:translateY(-4px); box-shadow:0 6px 20px rgba(13,148,136,.13); }
.weekday-label { font-size:.68rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.06em; margin-bottom:.4rem; }
.weekday-val   { font-size:1.35rem; font-weight:800; color:var(--teal); line-height:1.1; margin-bottom:.25rem; }
.weekday-unit  { font-size:.65rem; color:var(--muted); }

/* CHART */
.chart-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem; flex-wrap:wrap; gap:.75rem; }
.chart-title  { font-size:.95rem; font-weight:700; color:var(--text); }
.chart-meta   { display:flex; align-items:center; gap:.75rem; }
.toggle-wrap  { display:flex; background:#F3F4F6; border-radius:8px; padding:3px; }
.toggle-btn   { padding:.3rem .85rem; border:none; background:transparent; border-radius:6px; font-size:.75rem; font-weight:600; color:var(--muted); cursor:pointer; font-family:var(--font); transition:background .2s,color .2s; }
.toggle-btn.active { background:#fff; color:var(--teal); box-shadow:0 1px 4px rgba(0,0,0,.1); }
.chart-legend { display:flex; gap:.85rem; font-size:.72rem; color:var(--muted); align-items:center; }
.legend-dot   { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:.3rem; vertical-align:middle; }
.chart-wrap   { position:relative; height:280px; }
.chart-empty  { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; color:var(--muted); font-size:.875rem; gap:.5rem; }
.chart-empty-icon { font-size:2.5rem; }

/* ANOMALI */
.anomali-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
@media(max-width:700px){ .anomali-grid{ grid-template-columns:1fr; } }

/* POPUP */
.popup-overlay { position:fixed; inset:0; background:rgba(0,0,0,.45); display:flex; align-items:center; justify-content:center; z-index:9999; }
.popup-box     { background:#fff; border-radius:var(--radius); padding:2rem; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,.2); min-width:220px; }

@keyframes fadeUp { from{ opacity:0; transform:translateY(12px); } to{ opacity:1; transform:translateY(0); } }
</style>
@endsection

@section('content')
<div class="pred-wrap">
    @include('partials.sidebar')

    <main class="pred-main">

        <h1 class="page-heading">
            <span class="accent-orange">Prediksi</span>
            <span class="accent-teal">Volume Limbah</span>
        </h1>

        <div class="section-title">Parameter Input</div>
        <div class="pred-card">
            <div class="input-grid">
                <div class="field">
                    <label>Event Lag 1 (kemarin)</label>
                    <input type="number" step="0.01" id="eventLag1" placeholder="contoh: 22 (kali)">
                    <div class="hint">Jumlah aktif sensor kemarin</div>
                </div>
                <div class="field">
                    <label>Event Lag 2 (2 hari lalu)</label>
                    <input type="number" step="0.01" id="eventLag2" placeholder="contoh: 24 (kali)">
                    <div class="hint">Jumlah aktif sensor kemarin lusa</div>
                </div>
                <div class="field">
                    <label>Event Lag 3 (3 hari lalu)</label>
                    <input type="number" step="0.01" id="eventLag3" placeholder="contoh: 21 (kali)">
                    <div class="hint">Jumlah aktif sensor kemarin 3 hari sebelum</div>
                </div>
                <div class="field">
                    <label>Jumlah Kain </label>
                    <input type="number" id="jumlahKain" placeholder="contoh: 80-180 (potong)">
                    <div class="hint">Produksi kain hari ini</div>
                </div>
                <div class="field">
                    <label>Panjang Kain </label>
                    <input type="number" step="0.1" id="panjangKain" placeholder="contoh: 2.0-2.9 (meter)">
                    <div class="hint">Rata-rata panjang 1 potong kain</div>
                </div>
                <div class="field">
                    <button class="btn-run" id="submitManual">▶ Jalankan Prediksi</button>
                    <input type="hidden" id="forecastDays" value="7">
                </div>
            </div>
        </div>

        <div class="section-title">Hasil Prediksi</div>
        <div class="stats-grid">
            <div class="stat hl-teal">
                <div class="stat-label">SVR Forecast</div>
                <div class="stat-val" id="resSvrForecast">—</div>
                <div class="stat-unit">jumlah event hari ini</div>
            </div>
            <div class="stat hl-orange">
                <div class="stat-label">Estimasi Volume</div>
                <div class="stat-val" id="resVolume">—</div>
                <div class="stat-unit">liter limbah</div>
            </div>
            <div class="stat" id="statStatus">
                <div class="stat-label">Status OCSVM</div>
                <div class="stat-val" id="resStatus">—</div>
                <div id="statusBadge"></div>
            </div>
            <div class="stat" id="statTg">
                <div class="stat-label">Notifikasi Telegram</div>
                <div class="stat-val" id="valTg">—</div>
                <div class="stat-unit" id="subTg"></div>
            </div>
        </div>

        <div class="section-title" id="rekTitle" style="display:none">Rekomendasi Sistem</div>
        <div class="rek-card" id="rekCard">
            <div class="rek-header">
                <div class="rek-emoji" id="rekEmoji">—</div>
                <div>
                    <div class="rek-title" id="rekJudul">—</div>
                    <span class="rek-badge" id="rekBadge">—</span>
                </div>
            </div>
            <div class="rek-tindakan" id="rekTindakan">—</div>
            <div class="rek-grid" id="rekGrid">
                <div id="rekKimiaWrap">
                    <div class="rek-sub-title">🧪 Bahan Kimia</div>
                    <div id="rekKimia"></div>
                </div>
                <div id="rekInfraWrap">
                    <div class="rek-sub-title">🏗️ Tindakan Tambahan</div>
                    <div id="rekInfra"></div>
                </div>
            </div>
            <div id="rekTelegramStatus" style="font-size:.75rem;color:#6B7280;margin-top:.75rem"></div>
        </div>

        <div class="section-title">Prediksi Per Hari (7 Hari ke Depan)</div>
        <div class="weekday-grid">
            @for ($i = 1; $i <= 7; $i++)
            <div class="weekday-card">
                <div class="weekday-label" id="day-{{ $i }}-label">—</div>
                <div class="weekday-val" id="day-{{ $i }}-value">—</div>
                <div class="weekday-unit">liter</div>
            </div>
            @endfor
        </div>

        <div class="section-title">Tren Rolling Forecast</div>
        <div class="pred-card">
            <div class="chart-header">
                <div class="chart-title">Forecast Rolling SVR + Confidence Band</div>
                <div class="chart-meta">
                    <div class="toggle-wrap">
                        <button class="toggle-btn active" id="btnLiter" onclick="switchUnit('liter')">Liter</button>
                        <button class="toggle-btn" id="btnEvent" onclick="switchUnit('event')">Event</button>
                    </div>
                    <div class="chart-legend">
                        <span><span class="legend-dot" style="background:#0D9488"></span>Forecast</span>
                        <span><span class="legend-dot" style="background:rgba(13,148,136,.25)"></span>Confidence</span>
                    </div>
                </div>
            </div>
            <div class="chart-wrap">
                <div class="chart-empty" id="chartEmpty">
                    <div class="chart-empty-icon">📊</div>
                    Jalankan prediksi untuk melihat grafik
                </div>
                <canvas id="predictionChart" style="display:none"></canvas>
            </div>
        </div>

        <div class="section-title">Deteksi Anomali</div>
        <div class="pred-card">
            <div class="anomali-grid" id="anomaliesContainer">
                <p style="color:var(--muted);font-size:.875rem">Masukkan data lalu klik Prediksi untuk memulai.</p>
            </div>
        </div>
    </main>
</div>

<div id="loadingPopup" class="popup-overlay" style="display:none">
    <div class="popup-box">
        <div class="spinner" style="width:36px;height:36px;border-width:3.5px;margin:0 auto .75rem"></div>
        <p style="font-weight:700;color:var(--text);margin:0;font-size:.95rem">Memproses prediksi...</p>
        <p style="color:var(--muted);font-size:.8rem;margin:.4rem 0 0">Menghubungi model ML</p>
    </div>
</div>

<div id="messagePopup" class="popup-overlay" style="display:none">
    <div class="popup-box">
        <p id="messageText" style="font-weight:600;margin:0 0 1rem"></p>
        <button onclick="hideMessagePopup()" style="background:var(--orange);color:#fff;border:none;padding:.5rem 1.5rem;border-radius:8px;font-family:var(--font);font-weight:700;cursor:pointer">OK</button>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function () {
    const LITER_RATIO = 292;
    let predictionChart=null, lastData=null, chartUnit='liter';

    const SEV_CONFIG = {
        normal    : { cls:'sev-normal',     badge:'badge-normal',     label:'Normal' },
        ringan    : { cls:'sev-ringan',     badge:'badge-ringan',     label:'Spike Ringan' },
        sedang    : { cls:'sev-sedang',     badge:'badge-sedang',     label:'Spike Sedang' },
        berat     : { cls:'sev-berat',      badge:'badge-berat',      label:'Spike Berat' },
        peringatan: { cls:'sev-peringatan', badge:'badge-peringatan', label:'Drop — Peringatan' },
    };

    function initChart() {
        if (predictionChart) { predictionChart.destroy(); predictionChart=null; }
        predictionChart = new Chart(document.getElementById('predictionChart'), {
            type:'line',
            data:{ labels:[], datasets:[
                { label:'Upper', data:[], borderColor:'transparent', backgroundColor:'rgba(13,148,136,0.12)', pointRadius:0, fill:'+1', tension:.4 },
                { label:'Volume (liter)', data:[], borderColor:'#0D9488', backgroundColor:'transparent', borderWidth:2.5, pointBackgroundColor:[], pointBorderColor:'#fff', pointBorderWidth:2, pointRadius:5, pointHoverRadius:7, tension:.4, fill:false },
                { label:'Lower', data:[], borderColor:'transparent', backgroundColor:'rgba(13,148,136,0.12)', pointRadius:0, fill:false, tension:.4 }
            ]},
            options:{
                responsive:true, maintainAspectRatio:false,
                plugins:{
                    legend:{ display:false },
                    tooltip:{
                        backgroundColor:'#134E4A', titleColor:'#99F6E4', bodyColor:'#fff', padding:10, cornerRadius:10,
                        filter: item=>item.datasetIndex===1,
                        callbacks:{
                            label: ctx=>` ${ctx.parsed.y.toLocaleString('id-ID')} ${chartUnit==='liter'?'liter':'event'}`,
                            afterLabel: ctx=>{
                                const i=ctx.dataIndex-3;
                                if(i<0||!lastData?.forecasts?.[i]) return '';
                                const f=lastData.forecasts[i];
                                const lo=chartUnit==='liter'?f.lower_liter:f.lower_event;
                                const hi=chartUnit==='liter'?f.upper_liter:f.upper_event;
                                return ` Rentang: ${lo?.toLocaleString('id-ID')}–${hi?.toLocaleString('id-ID')}`;
                            }
                        }
                    }
                },
                scales:{
                    x:{ grid:{color:'#F3F4F6'}, ticks:{color:'#9CA3AF',font:{size:10,family:'Poppins'},maxRotation:30} },
                    y:{ grid:{color:'#F3F4F6'}, beginAtZero:false, ticks:{color:'#9CA3AF',font:{size:10,family:'Poppins'}, callback: v=>chartUnit==='liter'?v.toLocaleString('id-ID')+' L':v+' ev'} }
                }
            }
        });
    }
    initChart();

    $('#submitManual').click(async function() {
        const lag1=parseFloat($('#eventLag1').val());
        const lag2=parseFloat($('#eventLag2').val());
        const lag3=parseFloat($('#eventLag3').val());
        const kain=parseFloat($('#jumlahKain').val()||0);
        const pjg =parseFloat($('#panjangKain').val()||0);
        if([lag1,lag2,lag3].some(v=>isNaN(v))){ alert('Mohon isi ketiga nilai Event Lag.'); return; }

        $('#loadingPopup').css('display','flex');
        $('#submitManual').prop('disabled',true).text('Memproses...');

        try {
            const res = await fetch('/api/v1/predict', {
                method:'POST',
                headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content') },
                body: JSON.stringify({ event_lag1:lag1, event_lag2:lag2, event_lag3:lag3, jumlah_kain:kain, panjang_kain_m:pjg, days:7 })
            });
            if(!res.ok){ const e=await res.json(); throw new Error(e.message||'HTTP '+res.status); }
            const data = await res.json();
            if(data.error) throw new Error(data.error);

            const forecast =data.svr?.forecast??0;
            const isAnomaly=data.ocsvm?.is_anomaly??false;
            const score    =data.ocsvm?.score??0;
            const tgSent   =data.telegram_sent??false;
            const liter    =forecast*LITER_RATIO;
            const forecasts=data.forecasts??[];
            lastData={ lag1,lag2,lag3,forecast,isAnomaly,score,liter,forecasts };

            $('#resSvrForecast').text(forecast.toFixed(2));
            $('#resVolume').text(liter.toLocaleString('id-ID'));
            $('#statStatus').attr('class','stat '+(isAnomaly?'hl-red':'hl-green'));
            $('#resStatus').text(isAnomaly?'ANOMALI':'NORMAL');
            $('#statusBadge').html(isAnomaly
                ?'<span class="badge badge-anomali">⚠️ Peringatan Dini</span>'
                :'<span class="badge badge-normal">✅ Kondisi Aman</span>');
            $('#statTg').attr('class','stat '+(tgSent?'hl-red':'hl-green'));
            $('#valTg').text(tgSent?'Terkirim':'Normal');
            $('#subTg').text(tgSent?'Alert anomali dikirim':'Tidak ada notifikasi');

            // ── Weekday cards — label & nilai mulai hari ini ──────────
            const hariID = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            for (let i = 1; i <= 7; i++) {
                const d = new Date();
                d.setDate(d.getDate() + (i - 1)); // i=1 = hari ini
                $(`#day-${i}-label`).text(hariID[d.getDay()]);
                $(`#day-${i}-value`).text('—');
            }
            forecasts.forEach((f, i) => {
                $(`#day-${i + 1}-value`).text(
                    parseFloat(f.forecast_liter ?? 0).toLocaleString('id-ID', { maximumFractionDigits: 1 })
                );
            });

            renderChart();
            renderRekomendasi(data.rekomendasi, tgSent);
            updateAnomalies(data);

            $('#loadingPopup').css('display','none');
            $('#submitManual').prop('disabled',false).text('▶ Jalankan Prediksi');
        } catch(err) {
            $('#loadingPopup').css('display','none');
            $('#submitManual').prop('disabled',false).text('▶ Jalankan Prediksi');
            alert('Gagal: '+err.message); console.error(err);
        }
    });

    function renderChart() {
        if(!lastData) return;
        const{lag1,lag2,lag3,forecast,isAnomaly,forecasts}=lastData;
        const isLiter=chartUnit==='liter', mult=isLiter?LITER_RATIO:1;
        const labels=[],values=[],upper=[],lower=[],ptColors=[],today=new Date();
        [[lag3,-3],[lag2,-2],[lag1,-1]].forEach(([v,o])=>{
            const d=new Date(today); d.setDate(today.getDate()+o);
            labels.push(d.toLocaleDateString('id-ID',{day:'2-digit',month:'short'}));
            values.push(+(v*mult).toFixed(1)); upper.push(null); lower.push(null); ptColors.push('#0D9488');
        });
        forecasts.forEach((f,i)=>{
            const d=new Date(today); d.setDate(today.getDate()+i);
            labels.push(d.toLocaleDateString('id-ID',{day:'2-digit',month:'short'}));
            values.push(isLiter?(f.forecast_liter??0):(f.forecast_event??0));
            upper.push(isLiter?(f.upper_liter??null):(f.upper_event??null));
            lower.push(isLiter?(f.lower_liter??null):(f.lower_event??null));
            ptColors.push(i===0&&isAnomaly?'#EF4444':'#0D9488');
        });
        document.getElementById('chartEmpty').style.display='none';
        document.getElementById('predictionChart').style.display='block';
        predictionChart.data.labels=labels;
        predictionChart.data.datasets[0].data=upper;
        predictionChart.data.datasets[1].data=values;
        predictionChart.data.datasets[1].label=isLiter?'Volume (liter)':'Jumlah Event';
        predictionChart.data.datasets[1].pointBackgroundColor=ptColors;
        predictionChart.data.datasets[2].data=lower;
        predictionChart.options.scales.y.ticks.callback=v=>isLiter?v.toLocaleString('id-ID')+' L':v+' ev';
        predictionChart.update();
    }

    window.switchUnit=function(unit){
        chartUnit=unit;
        document.getElementById('btnLiter').className='toggle-btn'+(unit==='liter'?' active':'');
        document.getElementById('btnEvent').className='toggle-btn'+(unit==='event'?' active':'');
        if(lastData) renderChart();
    };

    function renderRekomendasi(rek,tgSent){
        if(!rek) rek={ severity:'normal',emoji:'✅',tindakan:'Kondisi volume limbah normal. Tidak diperlukan tindakan khusus.',bahan_kimia:[],infrastruktur:[] };
        const sev=rek.severity||'normal', cfg=SEV_CONFIG[sev]||SEV_CONFIG.normal;
        document.getElementById('rekTitle').style.display='block';
        document.getElementById('rekCard').className=`rek-card show ${cfg.cls}`;
        document.getElementById('rekEmoji').textContent=rek.emoji||'✅';
        document.getElementById('rekJudul').textContent=sev==='normal'?'Kondisi Sistem Normal':sev==='peringatan'?'Peringatan — Volume Drop':`Anomali Terdeteksi — ${cfg.label}`;
        const badge=document.getElementById('rekBadge');
        badge.className=`rek-badge ${cfg.badge}`; badge.textContent=cfg.label;
        document.getElementById('rekTindakan').textContent=rek.tindakan;
        const kimiaWrap=document.getElementById('rekKimiaWrap'), kimia=document.getElementById('rekKimia');
        if(rek.bahan_kimia?.length){
            kimiaWrap.style.display='block';
            kimia.innerHTML=rek.bahan_kimia.map(b=>`<div class="kimia-item"><div class="kimia-icon">🧪</div><div><div class="kimia-nama">${b.nama}</div><div class="kimia-dosis">📏 ${b.dosis}</div>${b.lokasi?`<div class="kimia-lokasi">📍 ${b.lokasi}</div>`:''}${b.alasan?`<div class="kimia-alasan">${b.alasan}</div>`:''}</div></div>`).join('');
        } else { kimiaWrap.style.display='none'; }
        const infraWrap=document.getElementById('rekInfraWrap'), infra=document.getElementById('rekInfra');
        if(rek.infrastruktur?.length){
            infraWrap.style.display='block';
            infra.innerHTML = rek.infrastruktur.map(i => `
    <div class="infra-item">
        <div class="infra-icon">🏗️</div>
        <div>
            <div class="infra-nama">${i.nama ?? i}</div>
            ${i.tindakan ? `<div class="infra-tindakan">${i.tindakan.replace(/\n/g,'<br>')}</div>` : ''}
            ${i.langkah && i.langkah.length ? `
                <ol style="margin-top:.4rem;padding-left:1.1rem;font-size:.73rem;color:#374151;line-height:1.8">
                    ${i.langkah.map(l => `<li>${l}</li>`).join('')}
                </ol>` : ''}
        </div>
    </div>`).join('');
        } else { infraWrap.style.display='none'; }
        document.getElementById('rekGrid').style.display=(rek.bahan_kimia?.length||rek.infrastruktur?.length)?'grid':'none';
        document.getElementById('rekTelegramStatus').textContent=tgSent?'✅ Notifikasi sudah dikirim ke Telegram':'';
    }

    function updateAnomalies(data){
        const container=$('#anomaliesContainer'); container.empty();
        const isAnomaly=data.ocsvm?.is_anomaly??false;
        if(!isAnomaly){ container.html('<p style="color:var(--muted);font-size:.875rem">Tidak ada anomali terdeteksi.</p>'); return; }
        const sev=data.rekomendasi?.severity||'sedang', cfg=SEV_CONFIG[sev]||SEV_CONFIG.sedang;
        const liter=(data.svr?.forecast??0)*LITER_RATIO;
        container.append(`
            <div style="border:1.5px solid #FCA5A5;border-radius:10px;padding:1rem;background:#FFF5F5">
                <div style="font-weight:700;font-size:.85rem;color:var(--text);margin-bottom:.4rem">${new Date().toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long'})}</div>
                <div style="font-size:.8rem;color:#374151;margin-bottom:.3rem"><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#EF4444;margin-right:6px;vertical-align:middle"></span>Volume: <strong>${liter.toLocaleString('id-ID',{maximumFractionDigits:0})} liter</strong></div>
                <div style="font-size:.73rem;color:#6B7280">OCSVM Score: ${(data.ocsvm?.score??0).toFixed(4)} — <span class="rek-badge ${cfg.badge}">${cfg.label}</span></div>
                ${data.telegram_sent?'<div style="font-size:.72rem;color:#059669;margin-top:.4rem">✅ Notifikasi terkirim ke Telegram</div>':''}
            </div>`);
    }

    window.hideMessagePopup=function(){ $('#messagePopup').css('display','none'); };
});
</script>
@endsection