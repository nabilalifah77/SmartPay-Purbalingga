{{-- resources/views/profile/index.blade.php --}}
@extends('layouts.app')
@section('title','Profil Saya')
@section('page-title','Profil Saya')

@section('content')

<div class="g-31">
    {{-- LEFT: Profile card --}}
    <div>
        {{-- Cover + Avatar --}}
        <div class="card" style="padding:0;overflow:hidden;margin-bottom:16px">
            <div class="profile-cover"></div>
            <div style="padding:52px 24px 22px;position:relative">
                <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 1)) }}</div>
                <div class="flex justify-between items-center mb-16">
                    <div>
                        <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800">{{ auth()->user()->name ?? 'Budi Santoso' }}</div>
                        <div style="font-size:13px;color:var(--text2);margin-top:2px">{{ auth()->user()->email ?? 'budi@gmail.com' }}</div>
                        <div style="display:flex;gap:8px;margin-top:8px">
                            <span class="badge badge-green">● Akun Aktif</span>
                            <span class="badge badge-yellow">⭐ Gold Member</span>
                        </div>
                    </div>
                    <button class="btn btn-ghost btn-sm" onclick="document.getElementById('editModal').style.display='flex'">✏️ Edit</button>
                </div>

                {{-- Info grid --}}
                @foreach([
                    ['🪪','NIK','3303 0101 0190 0001'],
                    ['📱','No. HP','0812-3456-7890'],
                    ['🏠','Alamat','Jl. Pemuda No. 12, Purbalingga'],
                    ['🏛️','Kecamatan','Purbalingga'],
                    ['📅','Terdaftar',now()->subMonths(3)->format('d M Y')],
                ] as $info)
                <div class="flex items-center gap-12" style="padding:9px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                    <span style="font-size:16px;width:22px;text-align:center;flex-shrink:0">{{ $info[0] }}</span>
                    <div style="font-size:12px;color:var(--text3);width:80px;flex-shrink:0">{{ $info[1] }}</div>
                    <div style="font-size:13px;font-weight:500">{{ $info[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- NFC Card --}}
        <div class="card">
            <div class="card-title mb-16" style="font-size:13px">📶 Kartu NFC Terdaftar</div>
            <div class="flex items-center gap-12">
                <div style="width:54px;height:36px;border-radius:8px;background:linear-gradient(135deg,var(--teal-600),var(--blue));display:flex;align-items:center;justify-content:center;font-size:18px">💳</div>
                <div style="flex:1">
                    <div style="font-size:13px;font-weight:600">Purbalingga Smart Card</div>
                    <div style="font-size:11px;color:var(--text3)">UID: A3:F2:4B:9C</div>
                </div>
                <div class="toggle on" onclick="this.classList.toggle('on');this.classList.toggle('off')"></div>
            </div>
            <div class="alert alert-info" style="margin-top:14px;font-size:12px">
                📶 Kartu NFC aktif — tap untuk login & bayar tanpa PIN
            </div>
        </div>
    </div>

    {{-- RIGHT: Settings --}}
    <div>
        {{-- SSO Sessions --}}
        <div class="card mb-16">
            <div class="card-head">
                <span class="card-title" style="font-size:13px">🔐 Sesi Login Aktif</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout Semua</button>
                </form>
            </div>
            @foreach([
                ['🖥️','Chrome · Windows 11','Purbalingga, ID · Sekarang','SSO GovID','green'],
                ['📱','Safari · iPhone 15','Purbalingga, ID · 2 jam lalu','Email','teal'],
                ['📱','Chrome · Android','Purbalingga, ID · 1 hari lalu','NIK','blue'],
            ] as $s)
            <div class="flex items-center gap-12" style="padding:11px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                <span style="font-size:22px;flex-shrink:0">{{ $s[0] }}</span>
                <div style="flex:1">
                    <div style="font-size:13px;font-weight:500">{{ $s[1] }}</div>
                    <div style="font-size:11px;color:var(--text3)">{{ $s[2] }}</div>
                </div>
                <div style="text-align:right">
                    <span class="badge badge-{{ $s[4] }}" style="font-size:10px">{{ $s[3] }}</span>
                    <button class="btn btn-ghost btn-sm" style="margin-top:4px;display:block">Logout</button>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Security Settings --}}
        <div class="card mb-16">
            <div class="card-title mb-16" style="font-size:13px">🔒 Keamanan Akun</div>
            @foreach([
                ['🔑','Ganti Password','Terakhir diubah 30 hari lalu','btn-ghost'],
                ['📱','Verifikasi 2FA','SMS OTP aktif','btn-outline'],
                ['🪪','Verifikasi KTP','Sudah diverifikasi ✓','btn-ghost'],
                ['📧','Email Verification','Terverifikasi ✓','btn-ghost'],
            ] as $s)
            <div class="flex items-center justify-between" style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                <div class="flex items-center gap-10">
                    <span style="font-size:17px">{{ $s[0] }}</span>
                    <div>
                        <div style="font-size:13px;font-weight:500">{{ $s[1] }}</div>
                        <div style="font-size:11px;color:var(--text3)">{{ $s[2] }}</div>
                    </div>
                </div>
                <button class="btn {{ $s[3] }} btn-sm">Ubah</button>
            </div>
            @endforeach
        </div>

        {{-- Preferences --}}
        <div class="card">
            <div class="card-title mb-16" style="font-size:13px">⚙️ Preferensi</div>
            @foreach([
                ['🔔','Notifikasi Transaksi','Kirim notif setiap transaksi','on'],
                ['📧','Email Laporan Bulanan','Kirim ringkasan tiap bulan','on'],
                ['🌐','Bahasa','Indonesia',''],
                ['🎨','Tema','Dark Mode',''],
            ] as $pref)
            <div class="flex justify-between items-center" style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
                <div class="flex items-center gap-10">
                    <span style="font-size:17px">{{ $pref[0] }}</span>
                    <div>
                        <div style="font-size:13px;font-weight:500">{{ $pref[1] }}</div>
                        @if($pref[3] !== '')<div style="font-size:11px;color:var(--text3)">{{ $pref[2] }}</div>
                        @else<div style="font-size:11px;color:var(--teal-300)">{{ $pref[2] }}</div>@endif
                    </div>
                </div>
                @if($pref[3] !== '')
                <div class="toggle {{ $pref[3] === 'on' ? 'on' : 'off' }}" onclick="this.classList.toggle('on');this.classList.toggle('off')"></div>
                @else
                <button class="btn btn-ghost btn-sm">Ubah</button>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Edit Profile Modal --}}
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:300;align-items:center;justify-content:center;backdrop-filter:blur(4px);overflow-y:auto;padding:20px">
    <div class="card" style="width:100%;max-width:480px;padding:28px">
        <div class="card-head">
            <span class="card-title">✏️ Edit Profil</span>
            <button onclick="document.getElementById('editModal').style.display='none'" style="background:none;border:none;cursor:pointer;font-size:20px;color:var(--text2)">✕</button>
        </div>
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" value="{{ auth()->user()->name ?? 'Budi Santoso' }}">
            </div>
            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input type="text" name="phone" class="form-input" value="{{ auth()->user()->phone ?? '08123456789' }}" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="address" class="form-input" placeholder="Alamat lengkap">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ auth()->user()->email ?? 'budi@gmail.com' }}">
            </div>
            <button type="submit" class="btn btn-teal btn-block">💾 Simpan Perubahan</button>
        </form>
    </div>
</div>

@endsection
