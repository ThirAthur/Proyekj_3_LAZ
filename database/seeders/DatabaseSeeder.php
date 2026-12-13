<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\Disbursement;
use App\Models\Muzaki;
use App\Models\Program;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Roles (Spatie)
        foreach (['ketua', 'penghimpun', 'penyalur', 'keuangan'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // 2. Users (password: password)
        $ketua = User::firstOrCreate(
            ['email' => 'ketua@lazbanjaran.id'],
            [
                'name' => 'Ust. Ketua LAZ',
                'password' => Hash::make('password'),
            ]
        );
        $ketua->syncRoles(['ketua']);

        $penghimpun = User::firstOrCreate(
            ['email' => 'penghimpun@lazbanjaran.id'],
            [
                'name' => 'Petugas Penghimpunan',
                'password' => Hash::make('password'),
            ]
        );
        $penghimpun->syncRoles(['penghimpun']);

        $penyalur = User::firstOrCreate(
            ['email' => 'penyalur@lazbanjaran.id'],
            [
                'name' => 'Petugas Pendayagunaan',
                'password' => Hash::make('password'),
            ]
        );
        $penyalur->syncRoles(['penyalur']);

        $keuangan = User::firstOrCreate(
            ['email' => 'keuangan@lazbanjaran.id'],
            [
                'name' => 'Petugas Keuangan',
                'password' => Hash::make('password'),
            ]
        );
        $keuangan->syncRoles(['keuangan']);

        // 3. Chart of Accounts (COA)
        $coas = [
            // Penerimaan
            ['code' => '40100001', 'name' => 'Penerimaan Zakat Maal Perusahaan', 'type' => 'penerimaan', 'fund_type' => 'zakat'],
            ['code' => '40100002', 'name' => 'Penerimaan Zakat Maal Individu', 'type' => 'penerimaan', 'fund_type' => 'zakat'],
            ['code' => '40100003', 'name' => 'Penerimaan Zakat Fitrah', 'type' => 'penerimaan', 'fund_type' => 'zakat'],
            ['code' => '40200001', 'name' => 'Penerimaan Infaq Umum', 'type' => 'penerimaan', 'fund_type' => 'infaq_umum'],
            ['code' => '40300001', 'name' => 'Penerimaan Shadaqah Program Pendidikan', 'type' => 'penerimaan', 'fund_type' => 'infaq_terikat'],
            ['code' => '40300002', 'name' => 'Penerimaan Shadaqah Program Dakwah', 'type' => 'penerimaan', 'fund_type' => 'infaq_terikat'],
            ['code' => '40300003', 'name' => 'Penerimaan Shadaqah Program Soskes', 'type' => 'penerimaan', 'fund_type' => 'infaq_terikat'],
            ['code' => '40300004', 'name' => 'Penerimaan Shadaqah Program Ekonomi', 'type' => 'penerimaan', 'fund_type' => 'infaq_terikat'],
            ['code' => '40300005', 'name' => 'Penerimaan Kemanusiaan Umum', 'type' => 'penerimaan', 'fund_type' => 'infaq_terikat'],
            ['code' => '40600002', 'name' => 'Penerimaan Infaq Titipan', 'type' => 'penerimaan', 'fund_type' => 'lainnya'],

            // Penyaluran
            ['code' => '50100100', 'name' => 'Penyaluran Zakat Fakir Miskin', 'type' => 'penyaluran', 'fund_type' => 'zakat'],
            ['code' => '50100200', 'name' => 'Penyaluran Zakat Amil', 'type' => 'penyaluran', 'fund_type' => 'amil'],
            ['code' => '50100600', 'name' => 'Penyaluran Zakat Fisabilillah', 'type' => 'penyaluran', 'fund_type' => 'zakat'],
            ['code' => '50300100', 'name' => 'Penyaluran Shadaqah Program Pendidikan', 'type' => 'penyaluran', 'fund_type' => 'infaq_terikat'],
            ['code' => '50300200', 'name' => 'Penyaluran Shadaqah Program Dakwah', 'type' => 'penyaluran', 'fund_type' => 'infaq_terikat'],
            ['code' => '50300300', 'name' => 'Penyaluran Shadaqah Program Soskes', 'type' => 'penyaluran', 'fund_type' => 'infaq_terikat'],
            ['code' => '50300400', 'name' => 'Penyaluran Shadaqah Program Ekonomi', 'type' => 'penyaluran', 'fund_type' => 'infaq_terikat'],
            ['code' => '50300500', 'name' => 'Penyaluran Program Kemanusiaan', 'type' => 'penyaluran', 'fund_type' => 'infaq_terikat'],
        ];

        $coaModels = [];
        foreach ($coas as $coa) {
            $coaModels[$coa['code']] = ChartOfAccount::firstOrCreate(['code' => $coa['code']], $coa);
        }

        // 4. 5 Program Utama + Program Turunan
        $mainPrograms = [
            ['name' => 'Program Pendidikan', 'category' => 'pendidikan', 'purpose' => 'Beasiswa dan sarana pendidikan umat'],
            ['name' => 'Program Dakwah', 'category' => 'dakwah', 'purpose' => 'Pembinaan dakwah dan syiar Islam'],
            ['name' => 'Program Sosial & Kesehatan (Soskes)', 'category' => 'soskes', 'purpose' => 'Bantuan kesehatan, takziyah, dan sosial'],
            ['name' => 'Program Ekonomi', 'category' => 'ekonomi', 'purpose' => 'Pemberdayaan modal usaha mandiri mustahik'],
            ['name' => 'Program Kemanusiaan', 'category' => 'kemanusiaan', 'purpose' => 'Tanggap bencana, pangan berkah, dan peduli yatim'],
        ];

        $mainProgModels = [];
        foreach ($mainPrograms as $mp) {
            $mainProgModels[$mp['category']] = Program::firstOrCreate(
                ['name' => $mp['name']],
                [
                    'category' => $mp['category'],
                    'is_main' => true,
                    'purpose' => $mp['purpose'],
                    'target_fund' => 25000000,
                    'status' => 'approved',
                    'proposed_by' => $ketua->id,
                    'approved_by' => $ketua->id,
                    'approved_at' => now(),
                ]
            );
        }

        $arruhama = Program::firstOrCreate(
            ['name' => 'Arruhama (Beasiswa Pendidikan)'],
            [
                'category' => 'pendidikan',
                'is_main' => false,
                'parent_id' => $mainProgModels['pendidikan']->id,
                'purpose' => 'Bantuan biaya pendidikan siswa kurang mampu',
                'target_fund' => 5000000,
                'allocated_fund' => 1500000,
                'start_date' => now()->startOfMonth(),
                'end_date' => now()->addMonths(3),
                'status' => 'approved',
                'proposed_by' => $penyalur->id,
                'approved_by' => $ketua->id,
                'approved_at' => now(),
            ]
        );

        $jumatBerkah = Program::firstOrCreate(
            ['name' => 'Jumat Berkah & Pena Dakwah'],
            [
                'category' => 'dakwah',
                'is_main' => false,
                'parent_id' => $mainProgModels['dakwah']->id,
                'purpose' => 'Berbagi paket makanan Jumat dan dukungan dakwah PJ',
                'target_fund' => 3000000,
                'allocated_fund' => 1000000,
                'start_date' => now()->startOfMonth(),
                'end_date' => now()->addMonths(2),
                'status' => 'approved',
                'proposed_by' => $penyalur->id,
                'approved_by' => $ketua->id,
                'approved_at' => now(),
            ]
        );

        Program::firstOrCreate(
            ['name' => 'Bantuan Modal Usaha Mandiri'],
            [
                'category' => 'ekonomi',
                'is_main' => false,
                'parent_id' => $mainProgModels['ekonomi']->id,
                'purpose' => 'Pengajuan bantuan modal usaha kecil binaan LAZ KLP Banjaran',
                'target_fund' => 4500000,
                'allocated_fund' => 0,
                'start_date' => now()->addDays(5),
                'end_date' => now()->addMonths(2),
                'status' => 'pending_approval',
                'proposed_by' => $penyalur->id,
            ]
        );

        // 5. Muzakis
        $m1 = Muzaki::firstOrCreate(['name' => 'H. Dedi Suryadi'], ['type' => 'individu', 'phone' => '081234567890', 'address' => 'Banjaran, Kab. Bandung']);
        $m2 = Muzaki::firstOrCreate(['name' => 'Hj. Nurhayati'], ['type' => 'individu', 'phone' => '081398765432', 'address' => 'Cintaasih, Banjaran']);
        $m3 = Muzaki::firstOrCreate(['name' => 'PJ Persis Bugel Girang'], ['type' => 'lembaga', 'phone' => '082111223344', 'address' => 'Bugel Girang, Banjaran']);

        // 6. Sample Transactions
        if (Transaction::count() === 0) {
            $samples = [
                [
                    'receipt_number' => 'KM0001',
                    'type' => 'masuk',
                    'date' => now()->subDays(5),
                    'coa_id' => $coaModels['40100002']->id,
                    'muzaki_id' => $m1->id,
                    'program_id' => null,
                    'amount' => 2000000,
                    'payment_method' => 'transfer',
                    'description' => 'Zakat Maal Individu an. H. Dedi Suryadi',
                    'classification' => 'ZAKAT MAL INDIVIDU',
                    'recorded_by' => $penghimpun->id,
                ],
                [
                    'receipt_number' => 'KM0002',
                    'type' => 'masuk',
                    'date' => now()->subDays(3),
                    'coa_id' => $coaModels['40200001']->id,
                    'muzaki_id' => $m2->id,
                    'program_id' => null,
                    'amount' => 800000,
                    'payment_method' => 'tunai',
                    'description' => 'Infaq Umum an. Hj. Nurhayati',
                    'classification' => 'INFAQ UMUM',
                    'recorded_by' => $penghimpun->id,
                ],
                [
                    'receipt_number' => 'KM0003',
                    'type' => 'masuk',
                    'date' => now()->subDays(2),
                    'coa_id' => $coaModels['40300001']->id,
                    'muzaki_id' => $m3->id,
                    'program_id' => $arruhama->id,
                    'amount' => 1500000,
                    'payment_method' => 'transfer',
                    'description' => 'Infaq Program Pendidikan Arruhama',
                    'classification' => 'PENDIDIKAN/ARRUHAMA',
                    'recorded_by' => $penghimpun->id,
                ],
                [
                    'receipt_number' => 'KM0004',
                    'type' => 'masuk',
                    'date' => now()->subDay(),
                    'coa_id' => $coaModels['40300002']->id,
                    'muzaki_id' => $m2->id,
                    'program_id' => $jumatBerkah->id,
                    'amount' => 1000000,
                    'payment_method' => 'tunai',
                    'description' => 'Infaq Program Jumat Berkah',
                    'classification' => 'DAKWAH/JUMAT BERKAH',
                    'recorded_by' => $penghimpun->id,
                ],
            ];

            foreach ($samples as $sample) {
                $tx = Transaction::create(array_merge($sample, [
                    'verification_status' => 'verified',
                    'verified_by' => $keuangan->id,
                    'verified_at' => now(),
                ]));
                $tx->calculateAllocations();
            }
        }

        // 7. Sample Disbursements
        if (Disbursement::count() === 0) {
            Disbursement::create([
                'voucher_number' => 'KK0001',
                'program_id' => $arruhama->id,
                'coa_id' => $coaModels['50300100']->id,
                'recipient_name' => 'Siswa Binaan MD Banjaran',
                'amount' => 600000,
                'date' => now()->subDays(1),
                'payment_method' => 'tunai',
                'description' => 'Penyaluran Beasiswa Pendidikan Arruhama',
                'classification' => 'PENDIDIKAN/ARRUHAMA',
                'recorded_by' => $penyalur->id,
            ]);

            Disbursement::create([
                'voucher_number' => 'KK0002',
                'program_id' => $jumatBerkah->id,
                'coa_id' => $coaModels['50300200']->id,
                'recipient_name' => 'Jamaah Masjid Persis Banjaran',
                'amount' => 450000,
                'date' => now(),
                'payment_method' => 'tunai',
                'description' => 'Penyaluran Paket Jumat Berkah',
                'classification' => 'DAKWAH/JUMAT BERKAH',
                'recorded_by' => $penyalur->id,
            ]);
        }
    }
}
