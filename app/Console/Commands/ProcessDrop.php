<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class ProcessDrop extends Command
{
    // Nama perintah untuk dijalankan di terminal nanti
    protected $signature = 'drop:process';
    protected $description = 'Gatekeeper untuk memproses antrian HypeDrop';

    public function handle()
    {
        $queueKey = "drop_queue:sneaker_001";
        $batchSize = 20; // Kita izinkan 5 orang masuk setiap 2 detik
        
        $this->info("Gatekeeper mulai menjaga pintu antrian...");

        while (true) {
            // 1. Ambil 5 orang teratas dari antrian (index 0 sampai 4)
            $luckyUsers = Redis::zrange($queueKey, 0, $batchSize - 1);

            if (!empty($luckyUsers)) {
                $this->info("Membukakan pintu untuk " . count($luckyUsers) . " orang...");

                foreach ($luckyUsers as $userId) {
                    // 2. Beri mereka "Tiket Masuk" (Token) yang berlaku selama 5 menit (300 detik)
                    Redis::setex("checkout_token:{$userId}", 300, true);
                    
                    // 3. Keluarkan mereka dari barisan antrian agar yang belakang bisa maju
                    Redis::zrem($queueKey, $userId);
                }
            }

            // Jeda 2 detik sebelum mengecek lagi (agar CPU tidak meledak)
            sleep(2);
        }
    }
}
