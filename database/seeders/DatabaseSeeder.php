<?php

namespace Database\Seeders;

use App\Models\Calibration;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Maintenance;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catUkur = Category::firstOrCreate(['code' => 'UKR'], ['name' => 'Alat Ukur & Timbangan', 'description' => 'Neraca analitik, pH meter, termometer, dll.']);
        $catOptik = Category::firstOrCreate(['code' => 'OPT'], ['name' => 'Alat Optik & Analisis', 'description' => 'Mikroskop, spektrofotometer, refraktometer, dll.']);
        $catTermal = Category::firstOrCreate(['code' => 'TRM'], ['name' => 'Alat Pemanas & Termal', 'description' => 'Oven, inkubator, autoklaf, hot plate, dll.']);
        $catSentri = Category::firstOrCreate(['code' => 'SNT'], ['name' => 'Sentrifugasi & Preparasi', 'description' => 'Centrifuge, vortex mixer, homogenizer, dll.']);

        $locKimia = Location::firstOrCreate(['name' => 'Lab Kimia Analitik'], ['building' => 'Gedung A - Lt. 2', 'pic_name' => 'Budi Santoso']);
        $locMikro = Location::firstOrCreate(['name' => 'Lab Mikrobiologi'], ['building' => 'Gedung B - Lt. 1', 'pic_name' => 'Siti Rahma']);
        $locFisika = Location::firstOrCreate(['name' => 'Lab Fisika Dasar'], ['building' => 'Gedung A - Lt. 1', 'pic_name' => 'Andi Wijaya']);

        $today = Carbon::today();

        $items = [
            [
                'code' => 'LAB-UKR-001',
                'name' => 'Neraca Analitik Ohaus PA214',
                'brand' => 'Ohaus',
                'model' => 'PA214',
                'serial_number' => 'SN-OHS-202301',
                'category_id' => $catUkur->id,
                'location_id' => $locKimia->id,
                'purchase_date' => '2023-03-15',
                'purchase_price' => 28500000,
                'condition' => 'baik',
                'status' => 'aktif',
                'calibration_interval_months' => 12,
                'last_calibration_date' => $today->copy()->subMonths(11)->subDays(20),
                'next_calibration_date' => $today->copy()->addDays(10),
                'maintenance_interval_months' => 6,
                'last_maintenance_date' => $today->copy()->subMonths(2),
                'next_maintenance_date' => $today->copy()->addMonths(4),
                'notes' => 'Gunakan di meja anti-getar.',
            ],
            [
                'code' => 'LAB-OPT-002',
                'name' => 'Spektrofotometer UV-Vis Shimadzu',
                'brand' => 'Shimadzu',
                'model' => 'UV-1900i',
                'serial_number' => 'SN-SHM-88210',
                'category_id' => $catOptik->id,
                'location_id' => $locKimia->id,
                'purchase_date' => '2022-08-10',
                'purchase_price' => 145000000,
                'condition' => 'baik',
                'status' => 'aktif',
                'calibration_interval_months' => 12,
                'last_calibration_date' => $today->copy()->subMonths(13),
                'next_calibration_date' => $today->copy()->subMonths(1),
                'maintenance_interval_months' => 6,
                'last_maintenance_date' => $today->copy()->subMonths(5)->subDays(15),
                'next_maintenance_date' => $today->copy()->addDays(15),
                'notes' => 'Kalibrasi sudah melewati jatuh tempo, segera jadwalkan.',
            ],
            [
                'code' => 'LAB-TRM-003',
                'name' => 'Autoklaf Vertikal Hirayama',
                'brand' => 'Hirayama',
                'model' => 'HV-50',
                'serial_number' => 'SN-HIR-44102',
                'category_id' => $catTermal->id,
                'location_id' => $locMikro->id,
                'purchase_date' => '2021-11-05',
                'purchase_price' => 92000000,
                'condition' => 'rusak_ringan',
                'status' => 'aktif',
                'calibration_interval_months' => 12,
                'last_calibration_date' => $today->copy()->subMonths(6),
                'next_calibration_date' => $today->copy()->addMonths(6),
                'maintenance_interval_months' => 3,
                'last_maintenance_date' => $today->copy()->subMonths(4),
                'next_maintenance_date' => $today->copy()->subMonths(1),
                'notes' => 'Karet seal pintu mulai aus, perlu penggantian.',
            ],
            [
                'code' => 'LAB-OPT-004',
                'name' => 'Mikroskop Binokuler Olympus',
                'brand' => 'Olympus',
                'model' => 'CX23',
                'serial_number' => 'SN-OLY-55912',
                'category_id' => $catOptik->id,
                'location_id' => $locMikro->id,
                'purchase_date' => '2024-01-20',
                'purchase_price' => 18500000,
                'condition' => 'baik',
                'status' => 'aktif',
                'calibration_interval_months' => 12,
                'last_calibration_date' => $today->copy()->subMonths(3),
                'next_calibration_date' => $today->copy()->addMonths(9),
                'maintenance_interval_months' => 6,
                'last_maintenance_date' => $today->copy()->subMonths(2),
                'next_maintenance_date' => $today->copy()->addMonths(4),
                'notes' => 'Lensa objektif bersih dan normal.',
            ],
            [
                'code' => 'LAB-SNT-005',
                'name' => 'Centrifuge Eppendorf 5810R',
                'brand' => 'Eppendorf',
                'model' => '5810R',
                'serial_number' => 'SN-EPP-99301',
                'category_id' => $catSentri->id,
                'location_id' => $locMikro->id,
                'purchase_date' => '2021-05-12',
                'purchase_price' => 115000000,
                'condition' => 'dalam_perbaikan',
                'status' => 'nonaktif',
                'calibration_interval_months' => 12,
                'last_calibration_date' => $today->copy()->subMonths(10),
                'next_calibration_date' => $today->copy()->addMonths(2),
                'maintenance_interval_months' => 6,
                'last_maintenance_date' => $today->copy()->subDays(5),
                'next_maintenance_date' => $today->copy()->addMonths(6),
                'notes' => 'Sedang perbaikan sistem pendingin rotor.',
            ],
            [
                'code' => 'LAB-UKR-006',
                'name' => 'pH Meter Benchtop Mettler Toledo',
                'brand' => 'Mettler Toledo',
                'model' => 'SevenCompact S220',
                'serial_number' => 'SN-MTL-77412',
                'category_id' => $catUkur->id,
                'location_id' => $locFisika->id,
                'purchase_date' => '2023-09-01',
                'purchase_price' => 24000000,
                'condition' => 'baik',
                'status' => 'dipinjam',
                'calibration_interval_months' => 6,
                'last_calibration_date' => $today->copy()->subMonths(5)->subDays(20),
                'next_calibration_date' => $today->copy()->addDays(10),
                'maintenance_interval_months' => 6,
                'last_maintenance_date' => $today->copy()->subMonths(3),
                'next_maintenance_date' => $today->copy()->addMonths(3),
                'notes' => 'Dipinjam untuk praktikum semester ini.',
            ],
        ];

        foreach ($items as $data) {
            $eq = Equipment::firstOrCreate(['code' => $data['code']], $data);

            if ($eq->maintenances()->count() === 0) {
                Maintenance::create([
                    'equipment_id' => $eq->id,
                    'maintenance_date' => $data['last_maintenance_date'],
                    'type' => $eq->condition === 'dalam_perbaikan' ? 'korektif' : 'preventif',
                    'technician' => 'Teknisi Lab Internal',
                    'description' => 'Pembersihan berkala, pengecekan fungsi komponen, dan pelumasan ringan.',
                    'cost' => 350000,
                    'condition_after' => $eq->condition,
                    'status' => $eq->condition === 'dalam_perbaikan' ? 'proses' : 'selesai',
                    'next_due_date' => $data['next_maintenance_date'],
                ]);
            }

            if ($eq->calibrations()->count() === 0) {
                Calibration::create([
                    'equipment_id' => $eq->id,
                    'calibration_date' => $data['last_calibration_date'],
                    'due_date' => $data['next_calibration_date'],
                    'certificate_number' => 'CERT-' . $eq->code . '-2026',
                    'provider' => 'Balai Kalibrasi Nasional (KAN)',
                    'result' => 'lulus',
                    'cost' => 1250000,
                    'notes' => 'Hasil kalibrasi dalam batas toleransi standar.',
                ]);
            }
        }
    }
}
