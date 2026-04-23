{{-- resources/views/history/index.blade.php --}}
@extends('layouts.app')
@section('title','Riwayat Transaksi')
@section('page-title','Riwayat Transaksi')

@section('content')

{{-- Filter Bar --}}
<form method="GET" action="{{ route('history.index') }}"
    style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:18px;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end">
    <div style="flex:1;min-width:140px">
        <label class="form-label">Kartu</label>
        <select name="card_id" class="form-select">
            <option value="">Semua Kartu</option>
            @foreach($cards ?? [] as $c)
            <option value="{{ $c->id }}" {{ request('card_id') == $c->id ? 'selected' : '' }}>{{ $c->masked_number }}</option>
            @endforeach
        </select>
    </div>
    <div style="flex:1;min-width:120px">
        <label class="form-label">Metode</label>
        <select name="method" class="form-select">
            <option value="">Semua</option>
            <option value="nfc"      {{ request('method')==='nfc'      ? 'selected':'' }}>📶 NFC</option>
            <option value="qr"       {{ request('method')==='qr'       ? 'selected':'' }}>📱 QR</option>
            <option value="online"   {{ request('method')==='online'   ? 'selected':'' }}>🌐 Online</option>
            <option value="transfer" {{ request('method')==='transfer' ? 'selected':'' }}>↔️ Transfer</option>
        </select>
    </div>
    <div style="flex:1;min-width:120px">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="">Semua</option>
            <option value="success" {{ request('status')==='success' ? 'selected':'' }}>Berhasil</option>
            <option value="pending" {{ request('status')==='pending' ? 'selected':'' }}>Proses</option>
            <option value="failed"  {{ request('status')==='failed'  ? 'selected':'' }}>Gagal</option>
        </select>
    </div>
    <div style="flex:1;min-width:130px">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="date_from" class="form-input" value="{{ request('date_from') }}">
    </div>
    <div style="flex:1;min-width:130px">
        <label class="form-label">Sampai</label>
        <input type="date" name="date_to" class="form-input" value="{{ request('date_to') }}">
    </div>
    <div style="display:flex;gap:8px;align-self:flex-end">
        <button type="submit" class="btn btn-teal btn-sm">Filter</button>
        <a href="{{ route('history.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    </div>
</form>

{{-- Summary chips --}}
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px">
    <div class="chip">📊 {{ $transactions->total() ?? 127 }} transaksi</div>
    <div class="chip">📤 Total keluar: <strong style="color:var(--teal-300);margin-left:4px">Rp 2.340.000</strong></div>
    <div class="chip">🎁 Total cashback: <strong style="color:var(--green);margin-left:4px">Rp 23.400</strong></div>
</div>

{{-- Transaction list --}}
<div class="card" style="padding:0;overflow:hidden">
    <div class="card-head" style="padding:18px 20px">
        <span class="card-title">📋 Daftar Transaksi</span>
        <button class="btn btn-ghost btn-sm">⬇️ Export CSV</button>
    </div>
    <div style="overflow-x:auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Merchant</th>
                    <th>Metode</th>
                    <th>Tanggal</th>
                    <th>Blockchain</th>
                    <th>Status</th>
                    <th style="text-align:right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions ?? [] as $tx)
                <tr onclick="window.location='{{ route('history.show', $tx->trx_id) }}'" style="cursor:pointer">
                    <td>
                        <div style="font-weight:500">{{ $tx->merchant_name }}</div>
                        <div style="font-size:11px;color:var(--text3)">{{ $tx->card->masked_number ?? '' }}</div>
                    </td>
                    <td><span style="font-size:17px">{{ $tx->method_icon }}</span> <span style="font-size:11px;color:var(--text3)">{{ strtoupper($tx->method) }}</span></td>
                    <td style="font-size:12px;color:var(--text3)">{{ $tx->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        @if($tx->blockchain_hash)
                        <span style="font-family:monospace;font-size:10px;color:var(--teal-400)">{{ substr($tx->blockchain_hash,0,14) }}...</span>
                        @else <span style="color:var(--text3);font-size:11px">—</span> @endif
                    </td>
                    <td><span class="badge badge-{{ $tx->status==='success'?'green':($tx->status==='pending'?'yellow':'red') }}">{{ $tx->status_badge['label'] }}</span></td>
                    <td style="text-align:right;font-family:'Syne',sans-serif;font-weight:700;color:{{ $tx->type==='debit'?'#fca5a5':'#7ef5c9' }}">{{ $tx->formatted_amount }}</td>
                </tr>
                @empty
                {{-- Demo rows --}}
                @foreach([
                    ['🍜','Warung Mbok Darmi','📶 NFC','18 Mar 2025, 12:30','0x3f9a...','success','Berhasil','-Rp 25.000','debit'],
                    ['🛒','Minimarket Sejahtera','📱 QR','18 Mar 2025, 09:15','0x1b7c...','success','Berhasil','-Rp 87.500','debit'],
                    ['⛽','SPBU Purbalingga','📶 NFC','17 Mar 2025, 16:45','0x8e2d...','success','Berhasil','-Rp 150.000','debit'],
                    ['💰','Top Up Saldo','↔️ Transfer','16 Mar 2025, 08:00','—','success','Berhasil','+Rp 500.000','credit'],
                    ['🏥','Klinik Pratama','🌐 Online','16 Mar 2025, 10:20','0x5a1f...','pending','Proses','-Rp 50.000','debit'],
                    ['🎁','Cashback 1%','📱 QR','15 Mar 2025, 14:10','0x7c3b...','success','Berhasil','+Rp 875','credit'],
                    ['🍕','Restoran Padang','📱 QR','15 Mar 2025, 13:00','0x2d8e...','success','Berhasil','-Rp 45.000','debit'],
                    ['🚌','Trans Purbalingga','📶 NFC','14 Mar 2025, 07:30','0x9f4a...','success','Berhasil','-Rp 5.000','debit'],
                ] as $r)
                <tr style="cursor:pointer" onmouseover="this.style.background='rgba(20,196,178,0.03)'" onmouseout="this.style.background=''">
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <span style="font-size:18px">{{ $r[0] }}</span>
                            <div>
                                <div style="font-weight:500;font-size:13.5px">{{ $r[1] }}</div>
                                <div style="font-size:10px;color:var(--text3)">4521 •••• •••• 8734</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;color:var(--text2)">{{ $r[2] }}</td>
                    <td style="font-size:12px;color:var(--text3)">{{ $r[3] }}</td>
                    <td><span style="font-family:monospace;font-size:10px;color:var(--teal-400)">{{ $r[4] }}</span></td>
                    <td><span class="badge badge-{{ $r[5]==='success'?'green':'yellow' }}">{{ $r[6] }}</span></td>
                    <td style="text-align:right;font-family:'Syne',sans-serif;font-weight:700;font-size:14px;color:{{ $r[8]==='debit'?'#fca5a5':'#7ef5c9' }}">{{ $r[7] }}</td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if(isset($transactions) && $transactions->hasPages())
<div style="display:flex;justify-content:center;gap:6px;margin-top:18px;flex-wrap:wrap">
    @if($transactions->onFirstPage())
        <span class="btn btn-ghost btn-sm" style="opacity:.35">← Prev</span>
    @else
        <a href="{{ $transactions->previousPageUrl() }}" class="btn btn-ghost btn-sm">← Prev</a>
    @endif
    @foreach($transactions->getUrlRange(1,$transactions->lastPage()) as $pg => $url)
        <a href="{{ $url }}" class="btn btn-sm {{ $pg===$transactions->currentPage() ? 'btn-teal' : 'btn-ghost' }}">{{ $pg }}</a>
    @endforeach
    @if($transactions->hasMorePages())
        <a href="{{ $transactions->nextPageUrl() }}" class="btn btn-ghost btn-sm">Next →</a>
    @else
        <span class="btn btn-ghost btn-sm" style="opacity:.35">Next →</span>
    @endif
</div>
@else
<div style="display:flex;justify-content:center;gap:6px;margin-top:18px">
    <span class="btn btn-ghost btn-sm" style="opacity:.35">← Prev</span>
    <span class="btn btn-teal btn-sm">1</span>
    <a href="#" class="btn btn-ghost btn-sm">2</a>
    <a href="#" class="btn btn-ghost btn-sm">3</a>
    <a href="#" class="btn btn-ghost btn-sm">Next →</a>
</div>
@endif

@endsection
