{{-- resources/views/payment/index.blade.php --}}
@extends('layouts.app')
@section('title','Payment Card')
@section('page-title','Payment Card & Saldo')

@section('content')

<div class="g-31 mb-24">
    {{-- LEFT: Card list --}}
    <div>
        <div class="sec-label">Kartu Saya</div>
        @forelse($cards ?? [] as $card)
        <div class="pay-card-visual mb-16" onclick="showCard({{ $card->id }})">
            <div class="flex justify-between items-center">
                <div style="font-family:'Syne',sans-serif;font-weight:800;font-size:15px;color:rgba(255,255,255,.9)">PURBALINGGA<br><small style="font-size:10px;opacity:.5;font-weight:400">Smart Card</small></div>
                <div style="width:28px;height:28px;border-radius:50%;border:2px solid rgba(255,255,255,.35);display:flex;align-items:center;justify-content:center;font-size:13px">📶</div>
            </div>
            <div class="card-chip-img" style="margin:16px 0 12px"></div>
            <div class="card-number">{{ $card->masked_number }}</div>
            <div class="flex justify-between items-center" style="margin-top:14px">
                <div><div style="font-size:10px;color:rgba(255,255,255,.4);margin-bottom:2px">Holder</div><div style="font-size:13px;font-weight:600">{{ $card->card_holder_name }}</div></div>
                <div style="text-align:right"><div style="font-size:10px;color:rgba(255,255,255,.4);margin-bottom:2px">Saldo</div><div style="font-size:18px;font-weight:800;color:var(--teal-300)">Rp {{ number_format($card->balance,0,',','.') }}</div></div>
            </div>
            <div style="margin-top:12px;display:flex;gap:8px">
                <span class="badge {{ $card->card_status === 'active' ? 'badge-green' : 'badge-red' }}">{{ $card->card_status === 'active' ? '● Aktif' : '✕ Diblokir' }}</span>
                <span style="font-size:11px;color:rgba(255,255,255,.3)">Exp: {{ $card->expires_at->format('m/y') }}</span>
                @if($card->nfc_enabled)<span class="badge badge-teal" style="font-size:10px">📶 NFC</span>@endif
            </div>
        </div>
        @empty
        {{-- Demo card --}}
        <div class="pay-card-visual mb-16">
            <div class="flex justify-between items-center">
                <div style="font-family:'Syne',sans-serif;font-weight:800;font-size:15px;color:rgba(255,255,255,.9)">PURBALINGGA<br><small style="font-size:10px;opacity:.5;font-weight:400">Smart Card</small></div>
                <div style="width:28px;height:28px;border-radius:50%;border:2px solid rgba(255,255,255,.35);display:flex;align-items:center;justify-content:center;font-size:13px">📶</div>
            </div>
            <div class="card-chip-img" style="margin:16px 0 12px"></div>
            <div class="card-number">4521 •••• •••• 8734</div>
            <div class="flex justify-between items-center" style="margin-top:14px">
                <div><div style="font-size:10px;color:rgba(255,255,255,.4);margin-bottom:2px">Holder</div><div style="font-size:13px;font-weight:600">BUDI SANTOSO</div></div>
                <div style="text-align:right"><div style="font-size:10px;color:rgba(255,255,255,.4);margin-bottom:2px">Saldo</div><div style="font-size:18px;font-weight:800;color:var(--teal-300)">Rp 1.500.000</div></div>
            </div>
            <div style="margin-top:12px;display:flex;gap:8px">
                <span class="badge badge-green">● Aktif</span>
                <span style="font-size:11px;color:rgba(255,255,255,.3)">Exp: 12/28</span>
                <span class="badge badge-teal" style="font-size:10px">📶 NFC</span>
            </div>
        </div>
        @endforelse

        {{-- Card Actions --}}
        <div class="g-2">
            <form action="{{ route('cards.topup', $cards->first()->id ?? 1) }}" method="POST">
                @csrf
                <input type="number" name="amount" class="form-input mb-8" placeholder="Nominal top up" min="10000" style="margin-bottom:8px">
                <button type="submit" class="btn btn-teal btn-block btn-sm">📥 Top Up</button>
            </form>
            <div>
                <form action="{{ route('cards.toggle-block', $cards->first()->id ?? 1) }}" method="POST" class="mb-8" style="margin-bottom:8px">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-block btn-sm">🔒 Blokir Kartu</button>
                </form>
                <button type="button" class="btn btn-ghost btn-block btn-sm" onclick="document.getElementById('setPinModal').style.display='flex'">🔑 Atur PIN</button>
            </div>
        </div>
    </div>

    {{-- RIGHT: Stats --}}
    <div>
        <div class="sec-label mb-16">Statistik Kartu</div>
        <div class="g-2 mb-16">
            @foreach([
                ['📤','Pengeluaran','Rp 320.000','Bulan ini'],
                ['📥','Top Up','Rp 500.000','Bulan ini'],
                ['🎁','Cashback','Rp 12.500','Total'],
                ['🔄','Transaksi','24x','Bulan ini'],
            ] as $s)
            <div class="stat-card" style="padding:16px">
                <div style="font-size:20px;margin-bottom:8px">{{ $s[0] }}</div>
                <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:800;color:var(--teal-400)">{{ $s[2] }}</div>
                <div style="font-size:11px;color:var(--text3);margin-top:3px">{{ $s[1] }} · {{ $s[3] }}</div>
            </div>
            @endforeach
        </div>

        {{-- Daily limit --}}
        <div class="card mb-16">
            <div class="card-head">
                <span class="card-title" style="font-size:13px">📊 Limit Harian</span>
                <span style="font-size:12px;color:var(--text3)">Rp 320.000 / Rp 5.000.000</span>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:6.4%"></div>
            </div>
            <div style="font-size:11px;color:var(--text3);margin-top:6px">Sisa: Rp 4.680.000</div>
        </div>

        {{-- Card settings --}}
        <div class="card">
            <div class="card-title mb-16" style="font-size:13px">⚙️ Pengaturan Kartu</div>
            @foreach([
                ['📶','NFC Payment','Bayar dengan tap kartu','on'],
                ['📱','QR Payment','Bayar dengan scan QR','on'],
                ['🌐','Online Payment','Transaksi e-commerce','off'],
                ['🔔','Notifikasi Transaksi','Kirim notif tiap transaksi','on'],
            ] as $s)
            <div class="flex justify-between items-center" style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.05);">
                <div class="flex items-center gap-8">
                    <span style="font-size:17px">{{ $s[0] }}</span>
                    <div>
                        <div style="font-size:13px;font-weight:500">{{ $s[1] }}</div>
                        <div style="font-size:11px;color:var(--text3)">{{ $s[2] }}</div>
                    </div>
                </div>
                <div class="toggle {{ $s[3] === 'on' ? 'on' : 'off' }}" onclick="this.classList.toggle('on');this.classList.toggle('off')"></div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Set PIN Modal --}}
<div id="setPinModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:300;align-items:center;justify-content:center;backdrop-filter:blur(4px)">
    <div class="card" style="width:100%;max-width:380px;padding:28px">
        <div class="card-head">
            <span class="card-title">🔑 Atur PIN Kartu</span>
            <button onclick="document.getElementById('setPinModal').style.display='none'" style="background:none;border:none;cursor:pointer;font-size:20px;color:var(--text2)">✕</button>
        </div>
        <form action="{{ route('cards.set-pin', $cards->first()->id ?? 1) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">PIN Baru (6 digit)</label>
                <input type="password" name="pin" class="form-input" maxlength="6" placeholder="••••••" style="letter-spacing:8px;font-size:22px;text-align:center;font-family:'Syne',sans-serif">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi PIN</label>
                <input type="password" name="pin_confirm" class="form-input" maxlength="6" placeholder="••••••" style="letter-spacing:8px;font-size:22px;text-align:center;font-family:'Syne',sans-serif">
            </div>
            <button type="submit" class="btn btn-teal btn-block">Simpan PIN</button>
        </form>
    </div>
</div>

@endsection
