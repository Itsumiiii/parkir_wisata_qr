<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class QRCodeService
{
    /**
     * Generate QR code for a ticket
     */
    public function generateQRCode($kodeTiket, $loket)
    {
        $data = json_encode([
            'kode' => $kodeTiket,
            'loket' => $loket,
            'timestamp' => now()->timestamp
        ]);

        $path = "qrcodes/{$kodeTiket}.svg";

        QrCode::format('svg')
              ->size(300)
              ->generate($data, storage_path("app/public/{$path}"));

        return $path;
    }
    
    /**
     * Validate QR code data
     */
    public function validateQRCode($kodeTiket)
    {
        // In a real implementation, you might want to validate the QR code data
        // For now, we'll just check if the ticket exists in the database
        $tiket = \App\Models\Transaksi::where('kode_tiket', $kodeTiket)->first();
        
        if (!$tiket) {
            return [
                'valid' => false,
                'message' => 'Ticket not found'
            ];
        }
        
        return [
            'valid' => true,
            'tiket' => $tiket
        ];
    }
}