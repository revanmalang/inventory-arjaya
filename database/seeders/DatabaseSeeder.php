<?php
namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Administrator', 'email' => 'admin@arjaya.local',
            'password' => Hash::make('admin123'), 'department' => 'admin', 'status' => 'active',
        ]);
        $ppic = User::firstOrCreate(['username' => 'ppic'], [
            'name' => 'Staf PPIC', 'email' => 'ppic@arjaya.local',
            'password' => Hash::make('ppic123'), 'department' => 'ppic',
        ]);
        User::firstOrCreate(['username' => 'produksi'], [
            'name' => 'Staf Produksi', 'email' => 'produksi@arjaya.local',
            'password' => Hash::make('produksi123'), 'department' => 'produksi',
        ]);

        if (Item::count() > 0) return;
        $rows = [
            ['BRG-001', 'Baut M8 x 30', 'Fastener', 'pcs', 200, 50],
            ['BRG-002', 'Kabel NYAF 1.5 mm', 'Elektrikal', 'meter', 150, 40],
            ['BRG-003', 'Sarung Tangan Kerja', 'APD', 'box', 12, 5],
            ['BRG-004', 'Bearing 6204', 'Spare Part', 'unit', 3, 5],
            ['BRG-005', 'Cat Epoksi Abu', 'Material', 'unit', 20, 6],
        ];
        foreach ($rows as [$kode, $nama, $kat, $sat, $stok, $min]) {
            $item = Item::create(['kode' => $kode, 'nama' => $nama, 'kategori' => $kat, 'satuan' => $sat, 'stok' => $stok, 'minimum_stok' => $min]);
            StockTransaction::create(['item_id' => $item->id, 'user_id' => $ppic->id, 'type' => 'IN', 'jumlah' => $stok, 'tanggal' => now()->toDateString(), 'keterangan' => 'Stok awal']);
        }
    }
}
