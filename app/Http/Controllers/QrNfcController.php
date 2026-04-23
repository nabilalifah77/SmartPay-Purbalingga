<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QrNfcController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'card' => (object) [
                'balance' => 1500000,
                'masked_number' => '4521 •••• •••• 8734',
            ],
            'defaultTab' => $request->query('tab', 'qr'),
        ];

        return view('qr.index', $data);
    }

    public function generate(Request $request)
    {
        return back()->with('success', 'QR berhasil digenerate.');
    }

    public function scan(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'QR berhasil dipindai.',
        ]);
    }

    public function nfcRead(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Kartu NFC terdeteksi.',
            'cardholder' => 'Budi Santoso',
            'amount' => 150000,
        ]);
    }
}
