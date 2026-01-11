<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        $this->db->table('users')->insert([
            'name'       => 'Admin Mas Dimas',
            'email'      => 'admin@masdimasolutions.com',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'phone'      => '081234567890',
            'address'    => 'Jl. Contoh No. 123, Jakarta',
            'role'       => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Create Sample Customer
        $this->db->table('users')->insert([
            'name'       => 'Pelanggan Demo',
            'email'      => 'pelanggan@demo.com',
            'password'   => password_hash('demo123', PASSWORD_DEFAULT),
            'phone'      => '081234567891',
            'address'    => 'Jl. Demo No. 456, Bandung',
            'role'       => 'customer',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Create Services
        $services = [
            [
                'name'        => 'Perpanjangan Tahunan',
                'description' => 'Layanan perpanjangan STNK tahunan untuk semua jenis kendaraan.',
                'price'       => 150000,
                'icon'        => 'bi-calendar-check',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Perpanjangan 5 Tahunan',
                'description' => 'Layanan perpanjangan STNK 5 tahunan termasuk ganti plat nomor.',
                'price'       => 350000,
                'icon'        => 'bi-calendar2-range',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Balik Nama',
                'description' => 'Layanan balik nama kendaraan dari pemilik lama ke pemilik baru.',
                'price'       => 500000,
                'icon'        => 'bi-person-lines-fill',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Mutasi Kendaraan',
                'description' => 'Layanan mutasi kendaraan antar wilayah/provinsi.',
                'price'       => 750000,
                'icon'        => 'bi-arrow-left-right',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($services as $service) {
            $this->db->table('services')->insert($service);
        }

        // Create Service Requirements
        $requirements = [
            // Perpanjangan Tahunan (service_id = 1)
            ['service_id' => 1, 'requirement_name' => 'STNK Asli', 'description' => 'STNK asli yang masih berlaku', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 1, 'requirement_name' => 'KTP Pemilik', 'description' => 'Fotokopi KTP pemilik kendaraan', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 1, 'requirement_name' => 'BPKB (Fotokopi)', 'description' => 'Fotokopi BPKB', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            
            // Perpanjangan 5 Tahunan (service_id = 2)
            ['service_id' => 2, 'requirement_name' => 'STNK Asli', 'description' => 'STNK asli yang masih berlaku', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 2, 'requirement_name' => 'BPKB Asli', 'description' => 'BPKB asli untuk verifikasi', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 2, 'requirement_name' => 'KTP Pemilik', 'description' => 'Fotokopi KTP pemilik kendaraan', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 2, 'requirement_name' => 'Cek Fisik Kendaraan', 'description' => 'Formulir hasil cek fisik kendaraan', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            
            // Balik Nama (service_id = 3)
            ['service_id' => 3, 'requirement_name' => 'STNK Asli', 'description' => 'STNK asli', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 3, 'requirement_name' => 'BPKB Asli', 'description' => 'BPKB asli untuk proses balik nama', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 3, 'requirement_name' => 'KTP Pemilik Baru', 'description' => 'Fotokopi KTP pemilik baru', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 3, 'requirement_name' => 'Kwitansi Jual Beli', 'description' => 'Kwitansi pembelian kendaraan', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 3, 'requirement_name' => 'Cek Fisik Kendaraan', 'description' => 'Formulir hasil cek fisik kendaraan', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            
            // Mutasi Kendaraan (service_id = 4)
            ['service_id' => 4, 'requirement_name' => 'STNK Asli', 'description' => 'STNK asli', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 4, 'requirement_name' => 'BPKB Asli', 'description' => 'BPKB asli', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 4, 'requirement_name' => 'KTP Pemilik', 'description' => 'Fotokopi KTP pemilik/pemohon', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 4, 'requirement_name' => 'Surat Keterangan Fiskal', 'description' => 'Surat keterangan fiskal antar daerah', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['service_id' => 4, 'requirement_name' => 'Cek Fisik Kendaraan', 'description' => 'Formulir hasil cek fisik kendaraan', 'is_mandatory' => 1, 'created_at' => date('Y-m-d H:i:s')],
        ];

        foreach ($requirements as $req) {
            $this->db->table('service_requirements')->insert($req);
        }
    }
}
