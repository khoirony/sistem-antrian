import http from 'k6/http';
import { check } from 'k6';

export const options = {
  // Langsung hajar dengan 100 orang bersamaan selama 10 detik
  vus: 100, 
  duration: '10s',
};

export default function () {
  // Langsung serang rute database lock
  const res = http.get('http://hypedrop.test/test-db-lock');
  
  check(res, {
    'Berhasil Beli (200)': (r) => r.status === 200,
    'Stok Habis (400)': (r) => r.status === 400,
  });
}