<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        // Simulasi data dari Database (Nanti bisa dihubungkan ke DB beneran)
        $data = [
            'username' => 'Pengguna SSO',
            'saldo' => 1250000,
            'fitur' => ['Bayar NFC', 'QRIS', 'Voucher', 'Riwayat']
        ];

        // Memanggil file view yang ada di resources/views/dashboard/index.blade.php
        return view('dashboard.index', $data);
    }
}
