import http from 'k6/http';
import { check } from 'k6';

export const options = {
  stages: [
    { duration: '10s', target: 5 },  // Naik cepat ke 500 orang/detik
    { duration: '20s', target: 20 }, // Hajar dengan 2000 orang/detik
    { duration: '10s', target: 0 },    // Turun kembali
  ],
};

export default function () {
  // k6 akan menembak rute /join berulang kali. 
  // Karena k6 tidak menyimpan cookie secara default, Laravel akan menganggap setiap request ini adalah user/session baru!
  const res = http.get('https://hypedrop.test/join');
  
  check(res, {
    'Status OK': (r) => r.status === 200 || r.status === 302, // 302 karena redirect ke waiting room
  });
}