<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission dulu
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions Barang (untuk Karyawan)
        $barangPermissions = [
            'barang.index',
            'barang.create',
            'barang.edit',
            'barang.delete',
        ];

        // Permissions Penjualan (untuk Kasir)
        $penjualanPermissions = [
            'penjualan.index',
            'penjualan.create',
            'penjualan.edit',
            'penjualan.delete',
        ];

        foreach ([...$barangPermissions, ...$penjualanPermissions] as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Role Admin — dapat semua permission
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // Role Karyawan
        $karyawan = Role::firstOrCreate(['name' => 'karyawan']);
        $karyawan->syncPermissions($barangPermissions);

        // Role Kasir
        $kasir = Role::firstOrCreate(['name' => 'kasir']);
        $kasir->syncPermissions($penjualanPermissions);
    }
}
