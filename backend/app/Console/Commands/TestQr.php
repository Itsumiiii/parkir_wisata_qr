<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TestQr extends Command
{
    protected $signature = 'test:qr';
    protected $description = 'Test QR Code Generation';

    public function handle()
    {
        $this->info('Testing QR Code Generation...');
        
        try {
            if (!extension_loaded('gd')) {
                $this->error('GD extension is NOT loaded!');
            } else {
                $this->info('GD extension is loaded.');
            }
            
            if (!extension_loaded('imagick')) {
                $this->warn('Imagick extension is NOT loaded.');
            } else {
                $this->info('Imagick extension is loaded.');
            }

            $path = storage_path('app/public/qrcodes/test.svg');
            $this->info("Generating to: $path");

            QrCode::format('svg')
                  ->size(300)
                  ->generate('Test QR Code', $path);
            
            $this->info('QR Code generated successfully!');
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error($e->getTraceAsString());
        }
    }
}
