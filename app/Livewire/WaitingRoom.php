<?php 

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Redis;

class WaitingRoom extends Component
{
    public $position = 0;
    public $totalQueue = 0;

    public function checkStatus()
    {
        $queueKey = "drop_queue:sneaker_001";
        $userId = session()->getId();
        
        // --- TAMBAHAN BARU: Cek apakah user ini sudah dapat akses masuk ---
        if (Redis::get("checkout_token:{$userId}")) {
            // Jika punya token, langsung arahkan ke halaman checkout
            return $this->redirect('/checkout', navigate: true);
        }
        // -----------------------------------------------------------------

        $rank = Redis::zrank($queueKey, $userId);
        $this->position = $rank !== null ? $rank + 1 : 0;
        $this->totalQueue = Redis::zcard($queueKey);
    }

    public function render()
    {
        $this->checkStatus();
        return view('livewire.waiting-room')->layout('components.layouts.app');
    }
}