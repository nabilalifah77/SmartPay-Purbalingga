<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SSO - SmartPay Purbalingga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg: #f4f8ff;
            --ink: #12304f;
            --muted: #6c7f96;
            --primary: #0d63c8;
            --primary-dark: #0a3a75;
            --primary-soft: #dcebff;
            --card: rgba(255, 255, 255, 0.82);
            --line: rgba(18, 48, 79, 0.10);
        }

        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(13, 99, 200, 0.22), transparent 26%),
                radial-gradient(circle at bottom right, rgba(38, 179, 255, 0.18), transparent 24%),
                linear-gradient(180deg, #f8fbff 0%, var(--bg) 100%);
        }

        .display-font {
            font-family: "Sora", sans-serif;
        }

        .phone-shell {
            position: relative;
            overflow: hidden;
            border-radius: 36px;
            border: 1px solid rgba(18, 48, 79, 0.08);
            background: linear-gradient(180deg, #ffffff 0%, #eef5ff 100%);
            box-shadow: 0 30px 70px rgba(18, 48, 79, 0.16);
        }

        .phone-shell::before {
            content: "";
            position: absolute;
            top: 14px;
            left: 50%;
            width: 34%;
            height: 22px;
            border-radius: 999px;
            transform: translateX(-50%);
            background: rgba(18, 48, 79, 0.08);
        }

        .glass-card {
            background: var(--card);
            border: 1px solid rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(18px);
            box-shadow: 0 20px 50px rgba(18, 48, 79, 0.10);
        }
    </style>
</head>
<body class="min-h-screen px-4 py-6 sm:px-6">
    <div class="mx-auto grid min-h-[calc(100vh-3rem)] max-w-6xl items-center gap-6 lg:grid-cols-[1fr_420px]">
        <section class="hidden lg:block">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-3 rounded-full border border-white/80 bg-white/70 px-4 py-2 text-sm font-semibold text-[#0d63c8] backdrop-blur">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-[#dcebff]">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    Akses pembayaran daerah dengan SSO
                </div>

                <h1 class="display-font mt-6 text-5xl font-extrabold leading-tight text-[#12304f]">
                    Masuk sekali, lalu langsung ke dashboard pembayaran.
                </h1>
                <p class="mt-5 max-w-lg text-lg leading-8 text-[#5d7390]">
                    Tampilan dibuat seperti aplikasi dompet digital: cepat, rapi, dan fokus ke saldo, bayar, serta riwayat transaksi. Bedanya, autentikasi tetap melalui SSO.
                </p>

                <div class="mt-8 grid gap-4 sm:grid-cols-3">
                    <div class="glass-card rounded-[28px] p-5">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-[#dcebff] text-[#0d63c8]">
                            <i class="fa-solid fa-user-lock"></i>
                        </div>
                        <p class="mt-4 text-sm font-extrabold uppercase tracking-[0.16em]">SSO Aman</p>
                        <p class="mt-2 text-sm leading-6 text-[#6c7f96]">Masuk pakai identitas terpusat tanpa registrasi berulang.</p>
                    </div>
                    <div class="glass-card rounded-[28px] p-5">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-[#dcebff] text-[#0d63c8]">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <p class="mt-4 text-sm font-extrabold uppercase tracking-[0.16em]">Bayar Cepat</p>
                        <p class="mt-2 text-sm leading-6 text-[#6c7f96]">Akses saldo, QRIS, voucher, dan pembayaran dalam satu layar.</p>
                    </div>
                    <div class="glass-card rounded-[28px] p-5">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-[#dcebff] text-[#0d63c8]">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <p class="mt-4 text-sm font-extrabold uppercase tracking-[0.16em]">Layanan Publik</p>
                        <p class="mt-2 text-sm leading-6 text-[#6c7f96]">Cocok untuk pembayaran daerah dengan identitas resmi pengguna.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto w-full max-w-md">
            <div class="phone-shell p-4 pt-10">
                <div class="rounded-[30px] bg-[linear-gradient(180deg,#0a3a75,#0d63c8)] p-6 text-white">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.28em] text-blue-100/80">SmartPay Purbalingga</p>
                            <h2 class="display-font mt-3 text-3xl font-extrabold">Login SSO</h2>
                            <p class="mt-3 max-w-xs text-sm leading-6 text-blue-100/85">Masuk ke aplikasi pembayaran daerah dengan akun SSO Anda.</p>
                        </div>
                        <div class="grid h-14 w-14 place-items-center rounded-[22px] bg-white/10 text-xl">
                            <i class="fa-solid fa-fingerprint"></i>
                        </div>
                    </div>
                </div>

                <div class="mt-4 rounded-[30px] bg-white p-6 shadow-[0_16px_40px_rgba(18,48,79,0.08)]">
                    <div class="mb-5 rounded-[24px] border border-[var(--line)] bg-[#f7faff] p-4">
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-[#7c91ab]">Metode Masuk</p>
                        <p class="mt-2 text-lg font-extrabold text-[#12304f]">Single Sign-On Pemerintah</p>
                        <p class="mt-2 text-sm leading-6 text-[#6c7f96]">Gunakan identitas resmi untuk membuka akses ke dashboard pembayaran.</p>
                    </div>

                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="mb-2 ml-1 block text-[11px] font-extrabold uppercase tracking-[0.22em] text-[#7c91ab]">Email / SSO ID</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-[#0d63c8]">
                                    <i class="fa-solid fa-circle-user"></i>
                                </span>
                                <input type="text" name="email" required class="w-full rounded-[22px] border border-transparent bg-[#f4f8ff] py-4 pl-12 pr-4 text-sm font-semibold text-[#12304f] outline-none transition focus:border-[#b8d5ff] focus:bg-white focus:ring-4 focus:ring-[#dcebff]" placeholder="Masukkan email atau ID SSO">
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 ml-1 block text-[11px] font-extrabold uppercase tracking-[0.22em] text-[#7c91ab]">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-[#0d63c8]">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" name="password" required class="w-full rounded-[22px] border border-transparent bg-[#f4f8ff] py-4 pl-12 pr-4 text-sm font-semibold text-[#12304f] outline-none transition focus:border-[#b8d5ff] focus:bg-white focus:ring-4 focus:ring-[#dcebff]" placeholder="Masukkan password">
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-[22px] bg-[linear-gradient(135deg,#0d63c8,#0a3a75)] py-4 text-sm font-extrabold uppercase tracking-[0.18em] text-white shadow-lg shadow-blue-200 transition hover:-translate-y-0.5">
                            Masuk ke Dashboard
                        </button>
                    </form>

                    <div class="relative my-5 flex items-center">
                        <div class="h-px flex-1 bg-slate-100"></div>
                        <span class="px-3 text-[10px] font-bold uppercase tracking-[0.28em] text-slate-300">Atau lewat SSO</span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2 rounded-[22px] bg-[#dcebff] px-4 py-4 text-sm font-extrabold uppercase tracking-[0.14em] text-[#0d63c8] transition hover:bg-[#0d63c8] hover:text-white">
                            <i class="fa-solid fa-id-card"></i> Gov ID
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2 rounded-[22px] bg-[#eef4fb] px-4 py-4 text-sm font-extrabold uppercase tracking-[0.14em] text-[#12304f] transition hover:bg-[#12304f] hover:text-white">
                            <i class="fa-solid fa-building-columns"></i> Dukcapil
                        </a>
                    </div>
                </div>

                <div class="px-2 pb-2 pt-4 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#8ca0b9]">SSO Login for Payment Experience</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
