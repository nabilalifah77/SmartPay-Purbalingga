{{-- resources/views/qr/index.blade.php --}}
@extends('layouts.app')
@section('title','QR & NFC')
@section('page-title','QR & NFC Scanner')

@section('content')

<div class="tabs">
    <button class="tab-item active" data-tab-button="qr" onclick="switchTab(this,'qr')">📱 QR Payment</button>
    <button class="tab-item" data-tab-button="nfc" onclick="switchTab(this,'nfc')">📶 NFC Tap</button>
    <button class="tab-item" data-tab-button="generate" onclick="switchTab(this,'generate')">🖨️ Generate QR</button>
    <button class="tab-item" data-tab-button="history" onclick="switchTab(this,'history')">📋 Riwayat Scan</button>
</div>

{{-- TAB: QR Scan --}}
<div id="tab-qr" class="tab-content">
    <div class="g-12">
        <div class="card text-center">
            <div class="card-head">
                <span class="card-title">📱 Scan QR untuk Bayar</span>
                <span class="badge badge-green">● Kamera Aktif</span>
            </div>
            <div class="scanner-box" id="qrScanBox" onclick="simulateScan()">
                <div style="position:relative;width:180px;height:180px;margin:0 auto 16px;border:3px solid var(--teal-500);border-radius:14px;overflow:hidden">
                    <div style="position:absolute;inset:0;background:rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;font-size:14px;color:var(--teal-300)">[ Kamera ]</div>
                    <div style="position:absolute;left:0;right:0;height:2px;background:var(--teal-500);box-shadow:0 0 8px rgba(20,196,178,0.8);animation:scanLine 2.5s ease-in-out infinite;top:50%"></div>
                    {{-- Corner markers --}}
                    <div style="position:absolute;top:8px;left:8px;width:24px;height:24px;border-top:3px solid var(--teal-400);border-left:3px solid var(--teal-400)"></div>
                    <div style="position:absolute;top:8px;right:8px;width:24px;height:24px;border-top:3px solid var(--teal-400);border-right:3px solid var(--teal-400)"></div>
                    <div style="position:absolute;bottom:8px;left:8px;width:24px;height:24px;border-bottom:3px solid var(--teal-400);border-left:3px solid var(--teal-400)"></div>
                    <div style="position:absolute;bottom:8px;right:8px;width:24px;height:24px;border-bottom:3px solid var(--teal-400);border-right:3px solid var(--teal-400)"></div>
                </div>
                <div style="font-size:14px;color:var(--text2);margin-bottom:8px">Arahkan kamera ke QR Code merchant</div>
                <div style="font-size:12px;color:var(--text3)">Kompatibel dengan QRIS Nasional</div>
                <button class="btn btn-teal btn-sm" style="margin-top:16px" onclick="simulateScan()">🎯 Simulasi Scan</button>
            </div>

            {{-- Scan result (hidden) --}}
            <div id="scanResult" style="display:none;margin-top:16px">
                <div class="alert alert-info">✅ QR Terdeteksi — Warung Mbok Darmi</div>
                <div class="form-group">
                    <label class="form-label">Nominal Pembayaran</label>
                    <input type="number" class="form-input" id="qrAmount" placeholder="Rp 0" style="font-family:'Syne',sans-serif;font-weight:700;font-size:20px">
                </div>
                <div class="g-2" style="gap:8px">
                    @foreach(['10.000','25.000','50.000','100.000'] as $nom)
                    <button class="btn btn-ghost btn-sm" onclick="document.getElementById('qrAmount').value={{ str_replace('.','',$nom) }}">Rp {{ $nom }}</button>
                    @endforeach
                </div>
                <button class="btn btn-teal btn-block" style="margin-top:16px;padding:13px" onclick="confirmQRPay()">
                    ✅ Konfirmasi Bayar
                </button>
            </div>
        </div>

        <div>
            <div class="card mb-16">
                <div class="card-title mb-16" style="font-size:13px">ℹ️ Info QR Payment</div>
                @foreach([
                    ['⚡','Proses < 2 detik','Transaksi langsung dikonfirmasi'],
                    ['🔒','Enkripsi AES-256','Data aman terenkripsi'],
                    ['✅','Kompatibel QRIS','Berlaku di 40+ juta merchant'],
                    ['🎁','Cashback 1%','Otomatis masuk saldo'],
                    ['⛓️','Blockchain','Setiap tx tercatat permanen'],
                ] as $info)
                <div class="flex items-center gap-12" style="padding:9px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                    <span style="font-size:18px;width:24px;text-align:center">{{ $info[0] }}</span>
                    <div>
                        <div style="font-size:13px;font-weight:500">{{ $info[1] }}</div>
                        <div style="font-size:11px;color:var(--text3)">{{ $info[2] }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="card">
                <div class="card-title mb-16" style="font-size:13px">💰 Saldo Aktif</div>
                <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--teal-400);margin-bottom:4px">
                    Rp {{ number_format($card->balance ?? 1500000, 0, ',', '.') }}
                </div>
                <div style="font-size:12px;color:var(--text3)">Kartu {{ $card->masked_number ?? '4521 •••• •••• 8734' }}</div>
                <div class="progress" style="margin-top:14px">
                    <div class="progress-fill" style="width:30%"></div>
                </div>
                <div style="font-size:11px;color:var(--text3);margin-top:5px">Limit harian: 30% terpakai</div>
            </div>
        </div>
    </div>
</div>

{{-- TAB: NFC --}}
<div id="tab-nfc" class="tab-content" style="display:none">
    <div class="g-12">
        <div class="card text-center">
            <div class="card-head">
                <span class="card-title">📶 NFC Tap to Pay</span>
                <span class="badge badge-green" id="nfcStatus">● Siap</span>
            </div>
            <div class="scanner-box" onclick="simulateNFC()">
                <div class="nfc-ring" id="nfcRing">📶</div>
                <div style="font-size:16px;font-weight:600;margin-bottom:6px">Tempelkan Kartu</div>
                <div style="font-size:13px;color:var(--text2);margin-bottom:8px">atau <strong style="color:var(--teal-300)">Purbalingga Smart Card</strong></div>
                <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin-top:14px">
                    <span class="chip" style="font-size:11px">ISO 14443 Type A/B</span>
                    <span class="chip" style="font-size:11px">NFC Forum</span>
                    <span class="chip" style="font-size:11px">EMV Contactless</span>
                </div>
                <button class="btn btn-teal btn-sm" style="margin-top:16px" onclick="simulateNFC()">🧪 Simulasi Tap</button>
            </div>
            <div id="nfcResult" style="display:none;margin-top:16px">
                <div class="alert alert-success">📶 Kartu NFC terdeteksi — BUDI SANTOSO</div>
                <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:var(--teal-400);margin:10px 0">Rp 150.000</div>
                <button class="btn btn-teal btn-block" style="padding:12px" onclick="alert('✅ Pembayaran NFC Berhasil!')">✅ Konfirmasi</button>
            </div>
        </div>

        <div>
            <div class="card mb-16">
                <div class="card-title mb-16" style="font-size:13px">📶 Keunggulan NFC</div>
                @foreach([
                    ['⚡','Ultra Cepat','< 0.5 detik untuk transaksi'],
                    ['🔒','Aman','Chip enkripsi hardware'],
                    ['📵','Offline Mode','Transaksi tanpa internet'],
                    ['🏷️','Voucher NFC','Redeem diskon otomatis'],
                    ['🚌','Multi-use','Transportasi & retail'],
                ] as $f)
                <div class="flex items-center gap-12" style="padding:9px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                    <span style="font-size:18px;width:24px;text-align:center">{{ $f[0] }}</span>
                    <div>
                        <div style="font-size:13px;font-weight:500">{{ $f[1] }}</div>
                        <div style="font-size:11px;color:var(--text3)">{{ $f[2] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="card">
                <div class="card-title mb-8" style="font-size:13px">🔧 Status NFC Reader</div>
                <div style="display:flex;align-items:center;gap:10px;padding:12px;background:rgba(29,185,139,0.06);border:1px solid rgba(29,185,139,0.2);border-radius:var(--radius-sm)">
                    <span style="font-size:22px">📡</span>
                    <div>
                        <div style="font-size:13px;font-weight:600;color:#7ef5c9">Reader Terhubung</div>
                        <div style="font-size:11px;color:var(--text3)">ACR122U · USB · Driver OK</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TAB: Generate QR --}}
<div id="tab-generate" class="tab-content" style="display:none">
    <div class="g-12">
        <div class="card">
            <div class="card-head"><span class="card-title">🖨️ Generate QR Code</span></div>
            <div class="form-group">
                <label class="form-label">Tipe QR</label>
                <select class="form-select" id="qrType" onchange="updateQR()">
                    <option value="payment">💰 Terima Pembayaran</option>
                    <option value="voucher">🏷️ Voucher Diskon</option>
                    <option value="identity">🪪 Identitas Digital</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Nominal / Nilai</label>
                <input type="number" class="form-input" id="qrValue" placeholder="Masukkan nominal" oninput="updateQR()">
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <input type="text" class="form-input" id="qrDesc" placeholder="Keterangan transaksi" oninput="updateQR()">
            </div>
            <button class="btn btn-teal btn-block" onclick="generateQR()">🖨️ Generate QR</button>
        </div>

        <div class="card text-center">
            <div class="card-title mb-16">Preview QR Code</div>
            <div class="qr-preview" id="qrPreview">
                <span style="font-size:80px">▦</span>
                <div class="qr-scan-line"></div>
            </div>
            <div style="font-size:13px;font-weight:600;color:var(--teal-300);margin-bottom:4px" id="qrLabel">Purbalingga Payment QR</div>
            <div style="font-size:12px;color:var(--text3);margin-bottom:18px" id="qrSub">4521 •••• •••• 8734</div>
            <div class="g-2" style="gap:8px">
                <button class="btn btn-ghost btn-sm">⬇️ Download</button>
                <button class="btn btn-outline btn-sm">📋 Copy Link</button>
            </div>
        </div>
    </div>
</div>

{{-- TAB: History --}}
<div id="tab-history" class="tab-content" style="display:none">
    <div class="card" style="padding:0;overflow:hidden">
        <div class="card-head" style="padding:18px 20px">
            <span class="card-title">📋 Riwayat Scan QR & NFC</span>
        </div>
        @foreach([
            ['📱','QR','Warung Mbok Darmi','Rp 25.000','2 jam lalu','success'],
            ['📶','NFC','Minimarket Sejahtera','Rp 87.500','5 jam lalu','success'],
            ['📱','QR','SPBU Purbalingga','Rp 150.000','1 hari lalu','success'],
            ['📶','NFC','Trans Purbalingga','Rp 5.000','1 hari lalu','success'],
            ['📱','QR','Klinik Pratama','Rp 50.000','2 hari lalu','pending'],
        ] as $r)
        <div class="flex items-center gap-14" style="padding:14px 20px;border-bottom:1px solid rgba(255,255,255,0.04)">
            <div style="width:40px;height:40px;border-radius:10px;background:rgba(20,196,178,0.1);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0">{{ $r[0] }}</div>
            <div style="flex:1">
                <div style="font-size:13.5px;font-weight:500">{{ $r[2] }}</div>
                <div style="font-size:11px;color:var(--text3);margin-top:2px">{{ $r[1] }} · {{ $r[5] === 'success' ? '✓ Berhasil' : '⏳ Proses' }} · {{ $r[4] }}</div>
            </div>
            <div style="font-family:'Syne',sans-serif;font-weight:700;color:#fca5a5">{{ $r[3] }}</div>
        </div>
        @endforeach
    </div>
</div>

@endsection

@push('scripts')
<script>
function switchTab(el, name) {
    document.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.style.display = 'none');
    el.classList.add('active');
    document.getElementById('tab-' + name).style.display = 'block';
}

document.addEventListener('DOMContentLoaded', () => {
    const defaultTab = @json($defaultTab ?? 'qr');
    const tabButton = document.querySelector(`[data-tab-button="${defaultTab}"]`);
    if (tabButton) {
        switchTab(tabButton, defaultTab);
    }
});

function simulateScan() {
    document.getElementById('scanResult').style.display = 'block';
}
function confirmQRPay() {
    const amt = document.getElementById('qrAmount').value;
    if (!amt) { alert('Masukkan nominal!'); return; }
    alert('✅ Pembayaran QR Rp ' + parseInt(amt).toLocaleString('id') + ' berhasil!');
}
function simulateNFC() {
    document.getElementById('nfcStatus').textContent = '📶 Mendeteksi...';
    document.getElementById('nfcStatus').className = 'badge badge-yellow';
    setTimeout(() => {
        document.getElementById('nfcStatus').textContent = '✅ Terdeteksi';
        document.getElementById('nfcStatus').className = 'badge badge-green';
        document.getElementById('nfcResult').style.display = 'block';
    }, 1500);
}
function generateQR() {
    const type = document.getElementById('qrType').value;
    const val  = document.getElementById('qrValue').value;
    const desc = document.getElementById('qrDesc').value;
    document.getElementById('qrLabel').textContent = desc || 'Purbalingga Payment QR';
    document.getElementById('qrSub').textContent = val ? 'Rp ' + parseInt(val).toLocaleString('id') : '4521 •••• •••• 8734';
}
</script>
@endpush
