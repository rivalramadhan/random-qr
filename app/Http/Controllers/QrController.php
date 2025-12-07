<?php

namespace App\Http\Controllers;

use App\Models\QrToken;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
// Import library generator QR
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    public function index()
    {
        return view('qr_scanner');
    }

    public function generate()
    {
        $randomString = Str::random(20);

        QrToken::create([
            'token_string' => $randomString,
        ]);

        $qrImage = QrCode::size(200)->generate($randomString);

        return redirect()->route('home')->with('generated_qr', $qrImage);
    }

    public function validateScannedQr(Request $request)
    {
        $scannedString = $request->input('code');

        $token = QrToken::where('token_string', $scannedString)
                        ->whereNull('used_at')
                        ->first();

        if ($token) {
            $token->update(['used_at' => now()]);

            
            return response()->json(['status' => 'success', 'message' => 'QR Valid! Memulai timer...']);
        } else {
            
            return response()->json(['status' => 'error', 'message' => 'QR Code tidak valid atau sudah digunakan!'], 400);
        }
    }
};
