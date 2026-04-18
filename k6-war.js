import http from 'k6/http';
import { sleep, check } from 'k6';

export const options = {
  vus: 30, // Simulasi 30 bot pembeli agresif
  duration: '30s',
};

export default function () {
  // 1. Masuk ke Pintu Utama (Otomatis membuat Session ID)
  http.get('http://hypedrop.test/join');
  
  // 2. Bot mencoba memaksa masuk Kasir berulang kali (maksimal 15 detik)
  let success = false;
  
  for (let i = 0; i < 15; i++) {
    // Tembak rute checkout
    let res = http.get('http://hypedrop.test/checkout');
    
    // Jika Gatekeeper sudah memberi token, Laravel akan mengembalikan HTTP 200 (Bukan 403)
    if (res.status === 200) {
      success = true;
      break; // Keluar dari perulangan, bot berhasil beli!
    }
    
    // Jika ditolak (403), bot tunggu 1 detik, lalu coba gedor lagi
    sleep(1);
  }

  // Catat hasilnya di terminal k6
  check(success, {
    'Bot Berhasil Melewati Gatekeeper & Kasir': (s) => s === true,
  });
}