{{-- resources/views/voucher/index.blade.php --}}
@extends('layouts.app')
@section('title','Voucher & Promo')
@section('page-title','Voucher & Promosi')

@section('content')

<div class="tabs">
    <button class="tab-item active" onclick="switchTab(this,'voucher')">🏷️ Voucher Saya</button>
    <button class="tab-item" onclick="switchTab(this,'promo')">🎁 Promo Aktif</button>
    <button class="tab-item" onclick="switchTab(this,'loyalty')">⭐ Loyalty Points</button>
    <button class="tab-item" onclick="switchTab(this,'redeem')">🔑 Redeem Kode</button>
</div>

{{-- TAB: Voucher --}}
<div id="tab-voucher" class="tab-content">

    {{-- Filter chips --}}
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px">
        @foreach(['Semua','Makanan','Transportasi','Kesehatan','Belanja','BBM'] as $cat)
        <button class="btn btn-ghost btn-sm {{ $loop->first ? 'btn-teal' : '' }}" onclick="filterCat(this,'{{ $cat }}')">{{ $cat }}</button>
        @endforeach
    </div>

    <div class="g-3">
        @forelse($vouchers ?? [] as $v)
        <div class="voucher-card">
            <div class="voucher-top">
                <div class="voucher-icon-wrap">{{ $v->icon }}</div>
                <div><div class="voucher-name">{{ $v->name }}</div><div class="voucher-merchant">{{ $v->merchant }}</div></div>
            </div>
            <div class="voucher-bottom">
                <div class="voucher-discount">{{ $v->discount }}</div>
                <div class="voucher-nfc">📶 NFC Tap</div>
            </div>
            <div style="padding:8px 20px 14px;display:flex;justify-content:space-between;align-items:center">
                <span class="voucher-expiry">Exp: {{ $v->expires_at?->format('d M Y') }}</span>
                <button class="btn btn-teal btn-sm" onclick="redeemVoucher({{ $v->id }})">Gunakan</button>
            </div>
        </div>
        @empty
        {{-- Demo vouchers --}}
        @foreach([
            ['🍜','Makan Siang Hemat','Warung Mbok Darmi','25%','31 Mar 2025'],
            ['🛒','Belanja Groceries','Minimarket Sejahtera','15%','30 Mar 2025'],
            ['⛽','BBM Subsidi','SPBU Purbalingga','Rp500/L','28 Mar 2025'],
            ['🏥','Layanan Kesehatan','Klinik Pratama','Gratis','25 Mar 2025'],
            ['🚌','Transportasi Umum','Trans Purbalingga','50%','30 Apr 2025'],
            ['☕','Kopi Pagi','Warung Kopi Joglo','20%','15 Apr 2025'],
        ] as $v)
        <div class="voucher-card">
            <div class="voucher-top">
                <div class="voucher-icon-wrap">{{ $v[0] }}</div>
                <div><div class="voucher-name">{{ $v[1] }}</div><div class="voucher-merchant">{{ $v[2] }}</div></div>
            </div>
            <div class="voucher-bottom">
                <div class="voucher-discount">{{ $v[3] }}</div>
                <div class="voucher-nfc">📶 NFC</div>
            </div>
            <div style="padding:8px 20px 14px;display:flex;justify-content:space-between;align-items:center">
                <span class="voucher-expiry">Exp: {{ $v[4] }}</span>
                <button class="btn btn-teal btn-sm" onclick="redeemVoucher('{{ $v[1] }}')">Gunakan</button>
            </div>
        </div>
        @endforeach
        @endforelse
    </div>
</div>

{{-- TAB: Promo --}}
<div id="tab-promo" class="tab-content" style="display:none">
    <div class="g-2">
        @foreach([
            ['🎯','Cashback 10% Weekend','Setiap Sabtu & Minggu berlaku cashback 10% untuk semua transaksi QR','Semua Merchant','31 Mar 2025','badge-green','Aktif'],
            ['🛍️','Belanja Hemat Ramadan','Diskon 20-50% di merchant partner pilihan selama bulan Ramadan','60+ Merchant','10 Apr 2025','badge-yellow','Segera Habis'],
            ['⛽','Subsidi BBM Warga','Potongan Rp 500/liter untuk warga Purbalingga ber-KTP lokal','SPBU se-Purbalingga','30 Apr 2025','badge-green','Aktif'],
            ['🏥','Pemeriksaan Gratis','Cek kesehatan gratis untuk lansia setiap hari Senin','Puskesmas & Klinik','30 Apr 2025','badge-green','Aktif'],
        ] as $p)
        <div class="card" style="border-left:3px solid var(--teal-500)">
            <div class="flex justify-between items-center mb-8">
                <span style="font-size:22px">{{ $p[0] }}</span>
                <span class="badge {{ $p[5] }}">{{ $p[6] }}</span>
            </div>
            <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;margin-bottom:8px">{{ $p[1] }}</div>
            <div style="font-size:13px;color:var(--text2);line-height:1.6;margin-bottom:14px">{{ $p[2] }}</div>
            <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text3)">
                <span>📍 {{ $p[3] }}</span>
                <span>⏰ Exp: {{ $p[4] }}</span>
            </div>
            <button class="btn btn-teal btn-sm" style="margin-top:12px">Klaim Promo</button>
        </div>
        @endforeach
    </div>
</div>

{{-- TAB: Loyalty --}}
<div id="tab-loyalty" class="tab-content" style="display:none">
    <div class="g-12">
        <div>
            <div class="card mb-16">
                <div class="flex justify-between items-center mb-16">
                    <div>
                        <div class="sec-label">Total Poin</div>
                        <div style="font-family:'Syne',sans-serif;font-size:40px;font-weight:800;color:var(--teal-400)">2.450</div>
                        <div style="font-size:12px;color:var(--text3)">≈ Rp 24.500 cashback</div>
                    </div>
                    <div style="text-align:right">
                        <span class="badge badge-yellow" style="font-size:13px;padding:6px 14px">⭐ Gold Member</span>
                        <div style="font-size:11px;color:var(--text3);margin-top:6px">Sejak Jan 2025</div>
                    </div>
                </div>
                <div style="font-size:12px;color:var(--text3);margin-bottom:6px">Progress ke Platinum (5.000 poin)</div>
                <div class="progress">
                    <div class="progress-fill" style="width:49%"></div>
                </div>
                <div style="font-size:11px;color:var(--text2);margin-top:6px">2.550 poin lagi ke Platinum</div>
            </div>

            <div class="card">
                <div class="card-title mb-16" style="font-size:13px">🎖️ Tier Membership</div>
                @foreach([
                    ['🥉','Silver','0 - 1.000 poin','1 poin/transaksi',''],
                    ['🥇','Gold','1.001 - 5.000 poin','2 poin/transaksi','badge-yellow'],
                    ['💎','Platinum','5.001+ poin','3 poin/transaksi','badge-teal'],
                ] as $tier)
                <div class="flex items-center gap-12" style="padding:10px;border-radius:var(--radius-sm);margin-bottom:6px;{{ $tier[4]==='badge-yellow'?'background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.2)':'' }}">
                    <span style="font-size:22px">{{ $tier[0] }}</span>
                    <div style="flex:1">
                        <div style="font-size:13px;font-weight:600">{{ $tier[1] }}</div>
                        <div style="font-size:11px;color:var(--text3)">{{ $tier[2] }}</div>
                    </div>
                    <div style="font-size:12px;color:var(--teal-300)">{{ $tier[3] }}</div>
                    @if($tier[4]==='badge-yellow')<span class="badge badge-yellow" style="font-size:10px">Saat ini</span>@endif
                </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-title mb-16" style="font-size:13px">📜 Riwayat Poin</div>
            @foreach([
                ['+20','Bayar QR Warung Mbok Darmi','2 jam lalu','green'],
                ['+50','Bayar NFC Minimarket','5 jam lalu','green'],
                ['-100','Redeem Voucher Kopi','1 hari lalu','red'],
                ['+30','Bayar SPBU NFC','1 hari lalu','green'],
                ['+100','Bonus Pendaftaran','3 hari lalu','green'],
            ] as $p)
            <div class="flex items-center gap-12" style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                <div style="width:36px;height:36px;border-radius:50%;background:rgba({{ $p[3]==='green'?'29,185,139':'239,68,68' }},0.1);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:{{ $p[3]==='green'?'#7ef5c9':'#fca5a5' }};flex-shrink:0">{{ $p[0] }}</div>
                <div style="flex:1">
                    <div style="font-size:13px;font-weight:500">{{ $p[1] }}</div>
                    <div style="font-size:11px;color:var(--text3)">{{ $p[2] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- TAB: Redeem --}}
<div id="tab-redeem" class="tab-content" style="display:none">
    <div style="max-width:480px;margin:0 auto">
        <div class="card text-center mb-16">
            <div style="font-size:42px;margin-bottom:12px">🎟️</div>
            <div style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:6px">Punya Kode Voucher?</div>
            <div style="font-size:13px;color:var(--text2);margin-bottom:20px">Masukkan kode voucher untuk mendapatkan diskon atau reward spesial</div>
            <div class="form-group">
                <input type="text" id="voucherCode" class="form-input"
                    placeholder="Contoh: PBG-2025-HEMAT"
                    style="letter-spacing:2px;text-align:center;font-family:'Syne',sans-serif;font-weight:700;font-size:16px;text-transform:uppercase">
            </div>
            <button class="btn btn-teal btn-block btn-lg" onclick="redeemCode()">🔑 Redeem Sekarang</button>
        </div>

        <div class="card">
            <div class="card-title mb-16" style="font-size:13px">📋 Cara Mendapatkan Kode</div>
            @foreach([
                ['🏛️','Kantor Kecamatan','Ambil kode di loket pelayanan'],
                ['📱','Aplikasi Pemkab','Login e-Purbalingga → Voucher'],
                ['🤝','Merchant Partner','Beli minimum Rp 100.000'],
                ['📧','Email Terdaftar','Kirim otomatis tiap bulan'],
            ] as $c)
            <div class="flex items-center gap-12" style="padding:9px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                <span style="font-size:18px;width:24px;text-align:center">{{ $c[0] }}</span>
                <div><div style="font-size:13px;font-weight:500">{{ $c[1] }}</div><div style="font-size:11px;color:var(--text3)">{{ $c[2] }}</div></div>
            </div>
            @endforeach
        </div>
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
function filterCat(el, cat) {
    document.querySelectorAll('.tabs + div button').forEach(b => b.classList.remove('btn-teal'));
    el.classList.add('btn-teal');
}
function redeemVoucher(id) {
    if (confirm('Gunakan voucher ini sekarang?')) {
        alert('📶 Tempelkan kartu NFC ke terminal merchant untuk redeem voucher!');
    }
}
function redeemCode() {
    const code = document.getElementById('voucherCode').value.toUpperCase();
    if (!code) { alert('Masukkan kode voucher!'); return; }
    alert('🎉 Kode ' + code + ' berhasil diaktifkan!\nVoucher telah ditambahkan ke akun Anda.');
}
</script>
@endpush
