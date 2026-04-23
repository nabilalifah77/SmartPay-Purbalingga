<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPay Purbalingga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg: #edf4fb;
            --ink: #163553;
            --muted: #6e829b;
            --line: rgba(22, 53, 83, 0.10);
            --primary: #2e6cb2;
            --primary-dark: #102d4d;
            --primary-soft: #dbe8f6;
            --surface: rgba(255, 255, 255, 0.82);
            --surface-solid: #ffffff;
            --success: #1fa46b;
            --warning: #f59e0b;
            --shadow: 0 24px 70px rgba(16, 45, 77, 0.14);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Plus Jakarta Sans", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(46, 108, 178, 0.18), transparent 28%),
                radial-gradient(circle at bottom right, rgba(31, 164, 107, 0.12), transparent 25%),
                linear-gradient(180deg, #f7fbff 0%, var(--bg) 100%);
        }

        .display-font { font-family: "Sora", sans-serif; }

        .glass {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: var(--shadow);
        }

        .section-card {
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(22px);
            box-shadow: var(--shadow);
        }

        .device {
            width: 100%;
            max-width: 360px;
            margin: 0 auto;
            border-radius: 38px;
            background: linear-gradient(180deg, #fbfdff 0%, #edf4fb 100%);
            border: 1px solid rgba(16, 45, 77, 0.08);
            box-shadow: 0 28px 70px rgba(16, 45, 77, 0.14);
            overflow: hidden;
            position: relative;
        }

        .device::before {
            content: "";
            position: absolute;
            top: 14px;
            left: 50%;
            transform: translateX(-50%);
            width: 34%;
            height: 22px;
            border-radius: 999px;
            background: rgba(16, 45, 77, 0.08);
            z-index: 5;
        }

        .device-body {
            min-height: 720px;
            padding: 34px 18px 20px;
        }

        .screen {
            display: none;
            animation: rise 0.35s ease;
        }

        .screen.active { display: block; }

        .status-chip {
            border-radius: 999px;
            padding: 0.5rem 0.9rem;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.16em;
        }

        .step-dot {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: #c0d5ea;
            transition: all 0.25s ease;
        }

        .step-dot.active {
            width: 38px;
            background: linear-gradient(90deg, var(--primary-dark), var(--primary));
        }

        .signal-ring {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto;
            border-radius: 999px;
            display: grid;
            place-items: center;
            color: var(--primary);
            background: radial-gradient(circle, rgba(46, 108, 178, 0.16), rgba(46, 108, 178, 0.03));
        }

        .signal-ring::before,
        .signal-ring::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            border: 2px solid rgba(46, 108, 178, 0.18);
            animation: pulse 2s ease-out infinite;
        }

        .signal-ring::after {
            animation-delay: 0.8s;
        }

        .signal-ring.paused::before,
        .signal-ring.paused::after {
            animation-play-state: paused;
            opacity: 0.22;
        }

        .scan-box {
            position: relative;
            width: 210px;
            height: 210px;
            margin: 0 auto;
            border-radius: 28px;
            border: 3px solid rgba(46, 108, 178, 0.18);
            background: linear-gradient(180deg, #f8fbff 0%, #eaf2fb 100%);
            overflow: hidden;
        }

        .scan-line {
            position: absolute;
            left: 16px;
            right: 16px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, #2e6cb2, transparent);
            box-shadow: 0 0 16px rgba(46, 108, 178, 0.35);
            animation: scanline 2.4s ease-in-out infinite;
        }

        .scan-corner {
            position: absolute;
            width: 28px;
            height: 28px;
            border-color: #2e6cb2;
            border-style: solid;
        }

        .scan-result {
            display: none;
        }

        .scan-result.show {
            display: block;
            animation: rise 0.3s ease;
        }

        @keyframes pulse {
            0% { transform: scale(0.78); opacity: 0.9; }
            100% { transform: scale(1.24); opacity: 0; }
        }

        @keyframes scanline {
            0% { top: 24px; }
            50% { top: 183px; }
            100% { top: 24px; }
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 640px) {
            .device-body { min-height: 680px; }
        }
    </style>
</head>
<body>
    @php
        $formattedSaldo = 'Rp ' . number_format($saldo ?? 1250000, 0, ',', '.');
        $username = $username ?? 'Pengguna SmartPay';
        $fitur = $fitur ?? ['Bayar NFC', 'QRIS', 'Voucher', 'Riwayat'];
        $quickActions = [
            ['icon' => 'fa-rss', 'label' => 'Bayar NFC', 'tone' => 'bg-[#102d4d] text-white'],
            ['icon' => 'fa-qrcode', 'label' => 'QRIS', 'tone' => 'bg-[#dbe8f6] text-[#2e6cb2]'],
            ['icon' => 'fa-ticket', 'label' => 'Voucher', 'tone' => 'bg-[#dbe8f6] text-[#2e6cb2]'],
            ['icon' => 'fa-clock-rotate-left', 'label' => 'Riwayat', 'tone' => 'bg-[#dbe8f6] text-[#2e6cb2]'],
        ];
        $timeline = [
            ['step' => '01', 'title' => 'Dashboard', 'meta' => 'Pembayaran'],
            ['step' => '02', 'title' => 'Input Nominal', 'meta' => 'Konfirmasi'],
            ['step' => '03', 'title' => 'Scan QRIS', 'meta' => 'Pindai'],
            ['step' => '04', 'title' => 'Tap NFC', 'meta' => 'Proses'],
            ['step' => '05', 'title' => 'Berhasil', 'meta' => 'Selesai'],
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 sm:py-6 lg:px-8">
        <header class="glass rounded-[28px] px-4 py-4 sm:px-6 sm:py-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-3">
                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-[linear-gradient(135deg,#4f8fda,#102d4d)] text-white shadow-lg shadow-blue-200/60">
                        <i class="fa-solid fa-wallet text-lg"></i>
                    </div>
                    <div>
                        <p class="display-font text-lg font-extrabold tracking-tight sm:text-xl">SMARTPAY PURBALINGGA</p>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-400 sm:text-[11px]">Dashboard Pembayaran</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-wrap sm:items-center">
                    <div class="rounded-2xl bg-white/90 px-4 py-3 text-center shadow-sm">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">User</p>
                        <p class="mt-1 text-sm font-bold text-[#102d4d]" id="header-username">{{ $username }}</p>
                    </div>
                    <div class="rounded-2xl bg-white/90 px-4 py-3 text-center shadow-sm">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Saldo</p>
                        <p class="mt-1 text-sm font-black text-[#102d4d]">{{ $formattedSaldo }}</p>
                    </div>
                </div>
            </div>
        </header>

        <section class="mt-5 grid gap-5 xl:grid-cols-[1.15fr_0.85fr]">
            <div class="space-y-5">
                <div class="section-card p-4 sm:p-6">
                    <div class="grid gap-4 md:grid-cols-[1.15fr_0.85fr]">
                        <div class="rounded-[28px] bg-[linear-gradient(180deg,#102d4d,#1a4677)] p-5 text-white sm:p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.26em] text-blue-100/70">Akun Aktif</p>
                                    <h1 id="hero-username" class="mt-2 display-font text-2xl font-extrabold sm:text-3xl">{{ $username }}</h1>
                                </div>
                                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white/10">
                                    <i class="fa-solid fa-user-check"></i>
                                </div>
                            </div>

                            <div class="mt-6 rounded-[24px] bg-white/10 p-4">
                                <div class="flex items-end justify-between gap-4">
                                    <div>
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-blue-100/70">Saldo Utama</p>
                                        <p class="mt-2 text-3xl font-black">{{ $formattedSaldo }}</p>
                                    </div>
                                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white/10 text-lg">
                                        <i class="fa-solid fa-rupiah-sign"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-3">
                                <button type="button" class="rounded-2xl bg-white/12 px-4 py-4 text-sm font-extrabold uppercase tracking-[0.16em] text-white">
                                    Top Up
                                </button>
                                <button id="pay-nfc-button" type="button" class="rounded-2xl bg-white px-4 py-4 text-sm font-extrabold uppercase tracking-[0.16em] text-[#102d4d]">
                                    Bayar NFC
                                </button>
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-[var(--line)] bg-white p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-slate-400">Status</p>
                                <span id="status-badge" class="status-chip bg-amber-50 text-amber-700">Siap</span>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                @foreach($quickActions as $action)
                                    <button
                                        type="button"
                                        class="rounded-[24px] {{ $action['tone'] }} p-4 text-left"
                                        @if($action['label'] === 'Bayar NFC') data-nfc-trigger @endif
                                        @if($action['label'] === 'QRIS') data-qris-trigger @endif
                                    >
                                        <div class="grid h-10 w-10 place-items-center rounded-2xl bg-white/15 text-base">
                                            <i class="fa-solid {{ $action['icon'] }}"></i>
                                        </div>
                                        <p class="mt-4 text-sm font-extrabold uppercase tracking-[0.14em]">{{ $action['label'] }}</p>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-card p-4 sm:p-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.26em] text-slate-400">Alur Pembayaran</p>
                            <div class="mt-3 flex items-center gap-3">
                                <span id="current-step-label" class="text-lg font-extrabold text-[#102d4d]">Dashboard</span>
                                <div class="flex items-center gap-2">
                                    <div class="step-dot active" data-step-dot="dashboard"></div>
                                    <div class="step-dot" data-step-dot="amount"></div>
                                    <div class="step-dot" data-step-dot="qris"></div>
                                    <div class="step-dot" data-step-dot="nfc"></div>
                                    <div class="step-dot" data-step-dot="success"></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button type="button" data-start-flow class="rounded-full bg-[#102d4d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2e6cb2]">
                                Buka Alur
                            </button>
                            <button type="button" data-reset-flow class="rounded-full border border-[#d3dfec] bg-white px-5 py-3 text-sm font-semibold text-[#102d4d] transition hover:border-[#2e6cb2] hover:text-[#2e6cb2]">
                                Reset
                            </button>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach($timeline as $item)
                            <div class="rounded-[24px] border border-[var(--line)] bg-white p-4">
                                <div class="flex items-center justify-between">
                                    <span class="display-font text-lg font-extrabold text-[#102d4d]">{{ $item['step'] }}</span>
                                    <span class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-slate-400">{{ $item['meta'] }}</span>
                                </div>
                                <p class="mt-6 text-base font-extrabold text-[#102d4d]">{{ $item['title'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="section-card p-4 sm:p-6">
                <div class="device">
                    <div class="device-body">
                        <div class="screen active" data-screen="dashboard">
                            <div class="rounded-[30px] bg-[linear-gradient(180deg,#102d4d,#1a4677)] px-5 pb-5 pt-12 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.26em] text-blue-100/70">Dashboard</p>
                                        <p id="preview-username" class="mt-2 text-lg font-bold">{{ $username }}</p>
                                    </div>
                                    <div class="grid h-10 w-10 place-items-center rounded-2xl bg-white/10">
                                        <i class="fa-solid fa-bell"></i>
                                    </div>
                                </div>

                                <div class="mt-5 rounded-[28px] bg-white/10 p-4">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-blue-100/70">Saldo</p>
                                    <p class="mt-2 text-3xl font-black">{{ $formattedSaldo }}</p>
                                    <div class="mt-4 grid grid-cols-2 gap-3">
                                        <button type="button" id="device-qris-button" class="rounded-2xl bg-white/10 px-4 py-3 text-[11px] font-extrabold uppercase tracking-[0.16em] text-white">QRIS</button>
                                        <button type="button" id="device-pay-button" class="rounded-2xl bg-white px-4 py-3 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#102d4d]">Bayar NFC</button>
                                    </div>
                                </div>
                            </div>

                            <div class="px-4 py-5">
                                <div class="grid grid-cols-4 gap-3">
                                    @foreach($fitur as $item)
                                        <div class="rounded-[22px] bg-white px-3 py-4 text-center shadow-sm">
                                            <div class="mx-auto grid h-10 w-10 place-items-center rounded-2xl bg-[#dbe8f6] text-[#2e6cb2]">
                                                <i class="fa-solid {{ $loop->index === 0 ? 'fa-rss' : ($loop->index === 1 ? 'fa-qrcode' : ($loop->index === 2 ? 'fa-ticket' : 'fa-receipt')) }}"></i>
                                            </div>
                                            <p class="mt-3 text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#102d4d]">{{ $item }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-5 space-y-3">
                                    <div class="rounded-[24px] border border-[var(--line)] bg-white p-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Merchant</p>
                                                <p class="mt-1 text-sm font-bold text-[#102d4d]">Layanan Pembayaran Pemkab</p>
                                            </div>
                                            <div class="grid h-11 w-11 place-items-center rounded-2xl bg-[#dbe8f6] text-[#2e6cb2]">
                                                <i class="fa-solid fa-building-columns"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-[24px] border border-[var(--line)] bg-white p-4">
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Metode</p>
                                        <div class="mt-3 flex items-center justify-between">
                                            <span class="text-sm font-bold text-[#102d4d]">NFC Card</span>
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.16em] text-emerald-700">Aktif</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="screen" data-screen="amount">
                            <div class="flex items-center gap-3 px-3 pt-10">
                                <button type="button" id="back-to-dashboard" class="grid h-11 w-11 place-items-center rounded-2xl bg-white text-[#102d4d] shadow-sm">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <div>
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-slate-400">Input</p>
                                    <p class="text-lg font-extrabold text-[#102d4d]">Nominal</p>
                                </div>
                            </div>

                            <div class="px-3 pt-5">
                                <div class="rounded-[30px] bg-white p-5 shadow-[0_18px_40px_rgba(16,45,77,0.08)]">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-slate-400">Pembayaran</p>
                                    <div class="mt-5 rounded-[24px] bg-[#edf4fb] px-4 py-5">
                                        <label class="block text-[11px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Nominal</label>
                                        <div class="mt-3 flex items-center gap-3">
                                            <span class="text-2xl font-black text-[#102d4d]">Rp</span>
                                            <input id="amount-input" type="number" min="1000" step="1000" value="125000" class="w-full bg-transparent text-3xl font-black text-[#102d4d] outline-none">
                                        </div>
                                    </div>

                                    <div class="mt-4 rounded-[24px] border border-[var(--line)] bg-slate-50 px-4 py-4">
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Preview</p>
                                        <p id="amount-preview" class="mt-2 text-2xl font-black text-[#102d4d]">Rp 125.000</p>
                                    </div>
                                </div>

                                <button id="confirm-amount-button" type="button" class="mt-5 w-full rounded-[24px] bg-[#2e6cb2] py-4 text-sm font-extrabold uppercase tracking-[0.16em] text-white shadow-lg shadow-blue-200">
                                    Lanjut Tap NFC
                                </button>
                            </div>
                        </div>

                        <div class="screen" data-screen="qris">
                            <div class="flex items-center gap-3 px-3 pt-10">
                                <button type="button" id="back-from-qris" class="grid h-11 w-11 place-items-center rounded-2xl bg-white text-[#102d4d] shadow-sm">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <div>
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-slate-400">Pindai</p>
                                    <p class="text-lg font-extrabold text-[#102d4d]">Scan QRIS</p>
                                </div>
                            </div>

                            <div class="px-3 pt-5 text-center">
                                <div class="rounded-[30px] bg-white p-5 shadow-[0_18px_40px_rgba(16,45,77,0.08)]">
                                    <div class="scan-box">
                                        <div class="scan-corner" style="top: 14px; left: 14px; border-width: 4px 0 0 4px; border-top-left-radius: 10px;"></div>
                                        <div class="scan-corner" style="top: 14px; right: 14px; border-width: 4px 4px 0 0; border-top-right-radius: 10px;"></div>
                                        <div class="scan-corner" style="bottom: 14px; left: 14px; border-width: 0 0 4px 4px; border-bottom-left-radius: 10px;"></div>
                                        <div class="scan-corner" style="bottom: 14px; right: 14px; border-width: 0 4px 4px 0; border-bottom-right-radius: 10px;"></div>
                                        <div class="scan-line"></div>
                                        <div class="grid h-full place-items-center text-[#2e6cb2]">
                                            <i class="fa-solid fa-qrcode text-7xl opacity-70"></i>
                                        </div>
                                    </div>

                                    <p class="mt-5 text-lg font-extrabold text-[#102d4d]">Arahkan kamera ke QRIS merchant</p>
                                    <p class="mt-2 text-sm leading-6 text-slate-500">Posisikan kode QR di dalam bingkai agar pembayaran bisa dipindai.</p>

                                    <button id="simulate-qris-button" type="button" class="mt-5 rounded-[22px] bg-[#2e6cb2] px-5 py-3 text-sm font-extrabold uppercase tracking-[0.16em] text-white shadow-lg shadow-blue-200">
                                        Simulasi Scan
                                    </button>

                                    <div id="qris-result" class="scan-result mt-5 rounded-[24px] border border-[var(--line)] bg-[#edf4fb] p-4 text-left">
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">QRIS Terdeteksi</p>
                                        <p class="mt-2 text-lg font-extrabold text-[#102d4d]">Warung Mbok Darmi</p>
                                        <div class="mt-3 flex items-center justify-between">
                                            <span class="text-sm font-semibold text-slate-500">Nominal</span>
                                            <span class="text-lg font-black text-[#102d4d]">Rp 25.000</span>
                                        </div>
                                        <button id="confirm-qris-button" type="button" class="mt-4 w-full rounded-[20px] bg-[#102d4d] py-3 text-sm font-extrabold uppercase tracking-[0.16em] text-white">
                                            Bayar Dengan QRIS
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="screen" data-screen="nfc">
                            <div class="rounded-[30px] bg-[linear-gradient(180deg,#102d4d,#1a4677)] px-6 pb-10 pt-12 text-center text-white">
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-blue-100/75">Tap NFC</p>
                                <p class="mt-3 display-font text-2xl font-extrabold">SmartPay Purbalingga</p>
                            </div>

                            <div class="px-4 py-8 text-center">
                                <div id="nfc-ring" class="signal-ring paused">
                                    <i class="fa-solid fa-wifi text-4xl"></i>
                                </div>
                                <p class="mt-8 text-xl font-extrabold text-[#102d4d]">Tempelkan Kartu</p>

                                <div class="mt-6 rounded-[24px] bg-[#edf4fb] px-4 py-4 text-left">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Nominal</p>
                                    <p id="nfc-amount" class="mt-2 text-2xl font-black text-[#102d4d]">Rp 125.000</p>
                                </div>
                            </div>
                        </div>

                        <div class="screen" data-screen="success">
                            <div class="rounded-[30px] bg-[linear-gradient(180deg,#102d4d,#1a4677)] px-6 pb-10 pt-12 text-center text-white">
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-blue-100/75">Pembayaran</p>
                                <p class="mt-3 display-font text-2xl font-extrabold">Berhasil</p>
                            </div>

                            <div class="px-4 py-8 text-center">
                                <div class="mx-auto grid h-24 w-24 place-items-center rounded-full bg-emerald-50 text-emerald-600 shadow-inner">
                                    <i class="fa-solid fa-check text-4xl"></i>
                                </div>

                                <div class="mt-6 space-y-3 text-left">
                                    <div class="rounded-[24px] border border-emerald-100 bg-emerald-50 px-4 py-4">
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-emerald-700">Nominal Dibayar</p>
                                        <p id="success-amount" class="mt-2 text-2xl font-black text-[#102d4d]">Rp 125.000</p>
                                    </div>
                                    <div class="rounded-[24px] border border-[var(--line)] bg-white px-4 py-4">
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Merchant</p>
                                        <p class="mt-2 text-base font-bold text-[#102d4d]">SmartPay Purbalingga</p>
                                    </div>
                                </div>

                                <button id="finish-button" type="button" class="mt-6 w-full rounded-[24px] bg-[#2e6cb2] py-4 text-sm font-extrabold uppercase tracking-[0.16em] text-white shadow-lg shadow-blue-200">
                                    Kembali ke Dashboard
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        const screens = document.querySelectorAll('[data-screen]');
        const stepDots = document.querySelectorAll('[data-step-dot]');
        const stepLabel = document.getElementById('current-step-label');
        const payButtons = [
            document.getElementById('pay-nfc-button'),
            document.getElementById('device-pay-button'),
            ...document.querySelectorAll('[data-nfc-trigger]'),
        ];
        const qrisButtons = [
            document.getElementById('device-qris-button'),
            ...document.querySelectorAll('[data-qris-trigger]'),
        ];
        const confirmAmountButton = document.getElementById('confirm-amount-button');
        const confirmQrisButton = document.getElementById('confirm-qris-button');
        const finishButton = document.getElementById('finish-button');
        const backToDashboardButton = document.getElementById('back-to-dashboard');
        const backFromQrisButton = document.getElementById('back-from-qris');
        const simulateQrisButton = document.getElementById('simulate-qris-button');
        const qrisResult = document.getElementById('qris-result');
        const amountInput = document.getElementById('amount-input');
        const amountPreview = document.getElementById('amount-preview');
        const nfcAmount = document.getElementById('nfc-amount');
        const successAmount = document.getElementById('success-amount');
        const statusBadge = document.getElementById('status-badge');
        const nfcRing = document.getElementById('nfc-ring');
        const startFlowButtons = document.querySelectorAll('[data-start-flow]');
        const resetFlowButton = document.querySelector('[data-reset-flow]');

        let nfcTimer = null;

        function formatRupiah(value) {
            const numeric = Number(value) || 0;
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(numeric);
        }

        function syncAmount() {
            const formatted = formatRupiah(amountInput.value);
            amountPreview.textContent = formatted;
            nfcAmount.textContent = formatted;
            successAmount.textContent = formatted;
        }

        function updateStatus(screen) {
            if (screen === 'dashboard') {
                statusBadge.textContent = 'Siap';
                statusBadge.className = 'status-chip bg-amber-50 text-amber-700';
                nfcRing.classList.add('paused');
            }

            if (screen === 'amount') {
                statusBadge.textContent = 'Input';
                statusBadge.className = 'status-chip bg-slate-100 text-slate-600';
                nfcRing.classList.add('paused');
            }

            if (screen === 'qris') {
                statusBadge.textContent = 'Scan';
                statusBadge.className = 'status-chip bg-blue-50 text-blue-700';
                nfcRing.classList.add('paused');
            }

            if (screen === 'nfc') {
                statusBadge.textContent = 'Proses';
                statusBadge.className = 'status-chip bg-blue-50 text-blue-700';
                nfcRing.classList.remove('paused');
            }

            if (screen === 'success') {
                statusBadge.textContent = 'Berhasil';
                statusBadge.className = 'status-chip bg-emerald-50 text-emerald-700';
                nfcRing.classList.add('paused');
            }
        }

        function setStep(screen) {
            screens.forEach((item) => item.classList.toggle('active', item.dataset.screen === screen));
            stepDots.forEach((dot) => dot.classList.toggle('active', dot.dataset.stepDot === screen));

            const labelMap = {
                dashboard: 'Dashboard',
                amount: 'Input Nominal',
                qris: 'Scan QRIS',
                nfc: 'Tap NFC',
                success: 'Berhasil',
            };

            stepLabel.textContent = labelMap[screen] || 'Dashboard';
            updateStatus(screen);
        }

        function resetFlow() {
            clearTimeout(nfcTimer);
            amountInput.value = 125000;
            syncAmount();
            setStep('dashboard');
        }

        payButtons.forEach((button) => {
            button?.addEventListener('click', () => {
                syncAmount();
                setStep('amount');
            });
        });

        qrisButtons.forEach((button) => {
            button?.addEventListener('click', () => {
                qrisResult?.classList.remove('show');
                setStep('qris');
            });
        });

        confirmAmountButton?.addEventListener('click', () => {
            clearTimeout(nfcTimer);
            syncAmount();
            setStep('nfc');
            nfcTimer = setTimeout(() => setStep('success'), 2200);
        });

        simulateQrisButton?.addEventListener('click', () => {
            qrisResult?.classList.add('show');
        });

        confirmQrisButton?.addEventListener('click', () => {
            setStep('success');
        });

        backToDashboardButton?.addEventListener('click', () => {
            clearTimeout(nfcTimer);
            setStep('dashboard');
        });

        backFromQrisButton?.addEventListener('click', () => {
            qrisResult?.classList.remove('show');
            setStep('dashboard');
        });

        finishButton?.addEventListener('click', () => {
            clearTimeout(nfcTimer);
            setStep('dashboard');
        });

        startFlowButtons.forEach((button) => {
            button.addEventListener('click', () => {
                setStep('amount');
                document.querySelector('.device')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });

        resetFlowButton?.addEventListener('click', resetFlow);
        amountInput?.addEventListener('input', syncAmount);

        syncAmount();
        setStep('dashboard');
    </script>
</body>
</html>
