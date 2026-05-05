@extends('layouts.app')

@section('title', 'Notification Settings')

@section('content')

<div class="page-title">Notification Settings</div>
<div class="page-sub">Atur preferensi notifikasi dan batas waktu duduk kamu di sini.</div>

<div style="display:grid; grid-template-columns:1fr 360px; gap:24px; align-items:start;">

    <!-- MAIN SETTINGS PANEL -->
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title"><i class="fas fa-sliders-h" style="color:var(--blue); margin-right:8px;"></i>Pengaturan</span>
        </div>
        <div class="panel-body">

            <!-- THRESHOLD -->
            <div style="margin-bottom:28px;">
                <label class="form-label" for="threshold">
                    <i class="fas fa-clock" style="color:var(--blue); margin-right:6px;"></i>
                    Batas Maksimum Duduk Sebelum Notifikasi
                </label>
                <div style="display:flex; align-items:center; gap:12px;">
                    <input type="number" id="threshold" value="{{ $settings->threshold ?? 120 }}" 
                           class="form-input" style="font-size:1.2rem; font-family:'Sora',sans-serif; font-weight:700; text-align:center; max-width:160px;">
                    <span style="font-size:.9rem; color:var(--gray);">menit</span>
                </div>
                <p class="form-hint">Default: 120 menit (2 jam)</p>
            </div>

            <!-- TOGGLES -->
            <div style="margin-bottom:24px;">
                <div style="font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--gray); margin-bottom:12px;">Saluran Notifikasi</div>

                <div class="toggle-row">
                    <div class="toggle-label">
                        <div class="icon-box icon-box-blue"><i class="fas fa-bell"></i></div>
                        <div class="tl-text">
                            <div class="tl-title">Website Notification</div>
                            <div class="tl-sub">Notifikasi langsung di dashboard</div>
                        </div>
                    </div>
                    <input type="checkbox" id="web_notif" class="styled-checkbox" {{ $settings->web_notif ? 'checked' : '' }}>
                </div>

                <div class="toggle-row">
                    <div class="toggle-label">
                        <div class="icon-box icon-box-green"><i class="fab fa-whatsapp"></i></div>
                        <div class="tl-text">
                            <div class="tl-title">WhatsApp Notification</div>
                            <div class="tl-sub">Kirim pesan ke nomor WhatsApp kamu</div>
                        </div>
                    </div>
                    <input type="checkbox" id="whatsapp_notif" class="styled-checkbox" {{ $settings->whatsapp_notif ? 'checked' : '' }}>
                </div>

                <!-- Phone Field -->
                <div id="waPhoneField" style="{{ $settings->whatsapp_notif ? '' : 'display:none;' }} margin: 8px 0 12px 56px;">
                    <label style="font-size:0.85rem; color:var(--gray); display:block; margin-bottom:4px;">Nomor WhatsApp</label>
                    <input type="tel" id="phone" value="{{ $settings->phone ?? '' }}"
                        placeholder="081234567890"
                        class="form-input" style="font-size:.875rem;">
                    <p class="form-hint">Contoh: 081234567890 (tanpa +62 di awal)</p>
                </div>

                <div class="toggle-row">
                    <div class="toggle-label">
                        <div class="icon-box icon-box-amber"><i class="fas fa-volume-up"></i></div>
                        <div class="tl-text">
                            <div class="tl-title">ESP32 Buzzer</div>
                            <div class="tl-sub">Peringatan suara dari perangkat Smart Chair</div>
                        </div>
                    </div>
                    <input type="checkbox" id="buzzer_notif" class="styled-checkbox" {{ $settings->buzzer_notif ? 'checked' : '' }}>
                </div>

            </div>

            <div id="saveStatus" style="display:none; padding:12px 16px; border-radius:12px; font-size:.875rem; text-align:center; margin-bottom:16px;"></div>

            <button type="button" onclick="saveSettings()" class="btn-primary" style="width:100%; justify-content:center; padding:14px;">
                <i class="fas fa-save"></i> Simpan Pengaturan
            </button>

        </div>
    </div>

    <!-- INFO SIDEBAR (Kode asli kamu) -->
    <div style="display:flex; flex-direction:column; gap:16px;">

        <div class="panel">
            <div class="panel-header">
                <span class="panel-title"><i class="fas fa-info-circle" style="color:var(--cyan); margin-right:8px;"></i>Info Perangkat</span>
            </div>
            <div class="panel-body" style="display:flex; flex-direction:column; gap:14px;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="icon-box icon-box-blue"><i class="fas fa-microchip"></i></div>
                    <div>
                        <div style="font-size:.82rem; font-weight:600; color:var(--dark);">ESP32 Microcontroller</div>
                        <div style="font-size:.73rem; color:var(--gray);">Dual-core 240MHz</div>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="icon-box icon-box-green"><i class="fas fa-wifi"></i></div>
                    <div>
                        <div style="font-size:.82rem; font-weight:600; color:var(--dark);">Status Koneksi</div>
                        <div style="display:flex; align-items:center; gap:6px; font-size:.73rem; color:#16a34a; margin-top:2px;">
                            <div class="online-dot" style="width:6px; height:6px;"></div> Online
                        </div>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="icon-box icon-box-amber"><i class="fas fa-clock"></i></div>
                    <div>
                        <div style="font-size:.82rem; font-weight:600; color:var(--dark);">Threshold Aktif</div>
                        <div style="font-size:.73rem; color:var(--gray);">{{ $settings->threshold ?? 120 }} menit</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, var(--dark), var(--dark-mid)); border-radius:20px; padding:20px; position:relative; overflow:hidden;">
            <div style="position:absolute; top:-40px; right:-40px; width:120px; height:120px; border-radius:50%; background:radial-gradient(circle, rgba(0,198,215,0.2), transparent); pointer-events:none;"></div>
            <div style="position:relative; z-index:1;">
                <div style="font-family:'Sora',sans-serif; font-size:.82rem; font-weight:700; color:var(--cyan); margin-bottom:10px;">
                    <i class="fas fa-lightbulb" style="margin-right:6px;"></i>Tips Kesehatan
                </div>
                <p style="font-size:.8rem; color:#8899BB; line-height:1.6; margin:0;">
                    WHO merekomendasikan istirahat setiap <strong style="color:white;">30–60 menit</strong> untuk mengurangi risiko penyakit akibat duduk terlalu lama.
                </p>
            </div>
        </div>

    </div>

</div>

<script>
document.getElementById('whatsapp_notif').addEventListener('change', function() {
    document.getElementById('waPhoneField').style.display = this.checked ? 'block' : 'none';
});

async function saveSettings() {
    const btn = document.querySelector('button[onclick="saveSettings()"]');
    const originalText = btn.innerHTML;
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    btn.disabled = true;

    const statusEl = document.getElementById('saveStatus');

    try {
        const payload = {
            threshold:      parseInt(document.getElementById('threshold').value) || 120,
            web_notif:      document.getElementById('web_notif').checked,
            whatsapp_notif: document.getElementById('whatsapp_notif').checked,
            buzzer_notif:   document.getElementById('buzzer_notif').checked,
            phone:          document.getElementById('phone').value.trim(),
        };

        console.log('Payload dikirim:', payload);   // ← Untuk debug

        const res = await fetch('/notifications/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        console.log('Response dari server:', data);

        statusEl.style.display = 'block';

        if (data.status === 'ok') {
            statusEl.style.background = '#f0fdf4';
            statusEl.style.color = '#16a34a';
            statusEl.style.border = '1px solid #bbf7d0';
            statusEl.innerHTML = `<i class="fas fa-check-circle"></i> ${data.message || 'Pengaturan berhasil disimpan!'}`;
        } else {
            statusEl.style.background = '#fff1f2';
            statusEl.style.color = '#e11d48';
            statusEl.style.border = '1px solid #fecdd3';
            statusEl.innerHTML = `<i class="fas fa-times-circle"></i> ${data.message || 'Gagal menyimpan pengaturan.'}`;
        }

    } catch (e) {
        console.error('Error saat save:', e);
        statusEl.style.display = 'block';
        statusEl.style.background = '#fff1f2';
        statusEl.style.color = '#e11d48';
        statusEl.style.border = '1px solid #fecdd3';
        statusEl.innerHTML = `<i class="fas fa-times-circle"></i> Terjadi kesalahan koneksi. Cek console browser.`;
    }

    setTimeout(() => { 
        if (statusEl.style.background.includes('#f0fdf4')) {
            statusEl.style.display = 'none';
        }
    }, 5000);

    btn.innerHTML = originalText;
    btn.disabled = false;
}
</script>

@endsection