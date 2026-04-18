<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class DropController extends Controller
{
    public function join()
    {
        // Gunakan session ID sebagai identitas unik user
        $userId = session()->getId();
        $queueKey = "drop_queue:sneaker_001";

        // Tambahkan ke Redis Sorted Set jika belum ada
        if (!Redis::zscore($queueKey, $userId)) {
            Redis::zadd($queueKey, microtime(true), $userId);
        }

        return redirect()->route('waiting-room');
    }
}