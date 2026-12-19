<?php

namespace Database\Seeders;

use App\Models\JenisKopi;
use App\Models\Kopi;
use App\Models\Penjualan;
use App\Models\StokMasuk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== User / Kasir =====
        $admin = User::create([
            'name' => 'Administrator', 'username' => 'admin', 'email' => 'admin@kopi.test',
            'no_hp' => '081200000001', 'role' => 'admin', 'password' => 'admin123',
        ]);
        $kasir1 = User::create([
            'name' => 'Rina Kasir', 'username' => 'kasir', 'email' => 'kasir@kopi.test',
            'no_hp' => '081200000002', 'role' => 'kasir', 'password' => 'kasir123',
        ]);
        $kasir2 = User::create([
            'name' => 'Budi Santoso', 'username' => 'budi', 'email' => 'budi@kopi.test',
            'no_hp' => '081200000003', 'role' => 'kasir', 'password' => 'kasir123',
        ]);

        // ===== Jenis Kopi =====
        $jenis = collect([
            ['kode' => 'ARB', 'nama' => 'Arabika', 'deskripsi' => 'Rasa lembut, asam buah, aroma kompleks.'],
            ['kode' => 'RBS', 'nama' => 'Robusta', 'deskripsi' => 'Rasa pahit kuat, kafein tinggi, body tebal.'],
            ['kode' => 'LBR', 'nama' => 'Liberika', 'deskripsi' => 'Aroma unik fruity & smoky.'],
            ['kode' => 'SPC', 'nama' => 'Specialty / Signature', 'deskripsi' => 'Menu racikan khas kedai.'],
            ['kode' => 'BNS', 'nama' => 'Biji Kopi (Bean)', 'deskripsi' => 'Kopi biji / bubuk kemasan untuk dibawa pulang.'],
        ])->mapWithKeys(fn ($j) => [$j['kode'] => JenisKopi::create($j)]);

        // ===== Produk Kopi + Price List =====
        $produk = [
            ['ARB', 'KP-001', 'Kopi Gayo Pour Over', 'cup', 28000, 40],
            ['ARB', 'KP-002', 'Kopi Toraja V60', 'cup', 30000, 35],
            ['ARB', 'KP-003', 'Kopi Kintamani Japanese', 'cup', 32000, 25],
            ['RBS', 'KP-004', 'Espresso Single Shot', 'cup', 18000, 60],
            ['RBS', 'KP-005', 'Americano', 'cup', 22000, 50],
            ['RBS', 'KP-006', 'Kopi Tubruk Lampung', 'cup', 15000, 45],
            ['LBR', 'KP-007', 'Liberika Jambi Manual Brew', 'cup', 30000, 4],
            ['SPC', 'KP-008', 'Es Kopi Susu Gula Aren', 'cup', 20000, 80],
            ['SPC', 'KP-009', 'Cappuccino', 'cup', 27000, 50],
            ['SPC', 'KP-010', 'Caffe Latte', 'cup', 27000, 50],
            ['SPC', 'KP-011', 'Vietnam Drip', 'cup', 23000, 30],
            ['BNS', 'KP-012', 'Biji Arabika Gayo 250gr', 'pack', 95000, 15],
            ['BNS', 'KP-013', 'Bubuk Robusta Temanggung 250gr', 'pack', 65000, 3],
        ];

        $kopi = collect($produk)->map(fn ($p) => Kopi::create([
            'jenis_kopi_id' => $jenis[$p[0]]->id, 'kode' => $p[1], 'nama' => $p[2],
            'satuan' => $p[3], 'harga' => $p[4], 'stok' => $p[5], 'stok_minimum' => 5,
        ]));

        foreach ($kopi->take(5) as $k) {
            StokMasuk::create([
                'kopi_id' => $k->id, 'user_id' => $admin->id, 'tanggal' => now()->subDays(10),
                'qty' => 20, 'keterangan' => 'Stok awal',
            ]);
        }

        // ===== Contoh transaksi 7 hari terakhir =====
        $kasirList = [$kasir1, $kasir2, $admin];
        $counter = [];
        $pelanggan = ['Andi', 'Siti', 'Dewi', 'Fajar', 'Putri', 'Rizky', 'Umum', 'Agus', 'Nadia', 'Yoga'];

        for ($d = 6; $d >= 0; $d--) {
            $tgl = now()->subDays($d);
            $jumlah = rand(2, 4);

            for ($t = 0; $t < $jumlah; $t++) {
                $waktu = $tgl->copy()->setTime(rand(8, 20), rand(0, 59));
                $key = $waktu->format('Ymd');
                $counter[$key] = ($counter[$key] ?? 0) + 1;

                $items = $kopi->filter(fn ($k) => $k->stok > 5)->random(rand(1, 3));
                $grand = 0;
                $totalItem = 0;
                $detail = [];

                foreach ($items as $k) {
                    $qty = rand(1, 3);
                    $sub = $k->harga * $qty;
                    $grand += $sub;
                    $totalItem += $qty;
                    $detail[] = ['kopi_id' => $k->id, 'qty' => $qty, 'harga' => $k->harga, 'subtotal' => $sub];
                    $k->decrement('stok', $qty);
                }

                $bayar = ceil($grand / 50000) * 50000;

                $p = Penjualan::create([
                    'no_transaksi' => 'TRX-' . $key . '-' . str_pad($counter[$key], 4, '0', STR_PAD_LEFT),
                    'tanggal' => $waktu,
                    'user_id' => $kasirList[array_rand($kasirList)]->id,
                    'nama_pelanggan' => $pelanggan[array_rand($pelanggan)],
                    'total_item' => $totalItem,
                    'grand_total' => $grand,
                    'bayar' => $bayar,
                    'kembali' => $bayar - $grand,
                ]);
                $p->created_at = $waktu;
                $p->save();
                $p->detail()->createMany($detail);
            }
        }
    }
}
