<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\TicketResponse;
use App\Models\User;
use App\Services\PriorityCalculatorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $calculator = app(PriorityCalculatorService::class);

        // Akun sintetis / anonim untuk demo & pengujian (bukan data pribadi nyata)
        $koordinator = User::updateOrCreate(
            ['email' => 'koordinator@contoh.local'],
            [
                'name' => 'Koordinator Layanan 01',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_KOORDINATOR,
            ]
        );

        $petugas1 = User::updateOrCreate(
            ['email' => 'petugas1@contoh.local'],
            [
                'name' => 'Petugas Teknis 01',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_PETUGAS,
            ]
        );

        $petugas2 = User::updateOrCreate(
            ['email' => 'petugas2@contoh.local'],
            [
                'name' => 'Petugas Teknis 02',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_PETUGAS,
            ]
        );

        $pelapor1 = User::updateOrCreate(
            ['email' => 'pelapor1@contoh.local'],
            [
                'name' => 'Pelapor Simulasi A',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_PELAPOR,
            ]
        );

        $pelapor2 = User::updateOrCreate(
            ['email' => 'pelapor2@contoh.local'],
            [
                'name' => 'Pelapor Simulasi B',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_PELAPOR,
            ]
        );

        $categoriesData = [
            [
                'name' => 'Jaringan & Internet',
                'description' => 'Kendala Wi-Fi, koneksi LAN laboratorium, dan akses server lokal.',
                'default_sla_hours' => 8,
            ],
            [
                'name' => 'Sistem Informasi Akademik',
                'description' => 'Kendala login portal, KRS, sinkronisasi data, dan gangguan aplikasi web.',
                'default_sla_hours' => 4,
            ],
            [
                'name' => 'Fasilitas & Perangkat Lab',
                'description' => 'Kerusakan proyektor, PC laboratorium, AC ruangan, atau kelistrikan.',
                'default_sla_hours' => 24,
            ],
            [
                'name' => 'Administrasi & Surat Layanan',
                'description' => 'Permintaan surat keterangan, akses ruangan, dan layanan administratif.',
                'default_sla_hours' => 48,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $categories[$item['name']] = Category::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'default_sla_hours' => $item['default_sla_hours'],
                    'is_active' => true,
                ]
            );
        }

        if (Ticket::query()->exists()) {
            return;
        }

        // 1. Tiket Ditanggapi — High (3x2) pada SIAKAD (SLA default 4j -> 0.5x = 2j), sudah lewat 4j agar demo eskalasi menaikkan prioritas ke Critical!
        $catSiakad = $categories['Sistem Informasi Akademik'];
        $createdAt1 = now()->subHours(4);
        $calc1 = $calculator->calculate(3, 2, $createdAt1, $catSiakad->default_sla_hours);
        $ticket1 = Ticket::create([
            'ticket_code' => 'HD-'.now()->format('Y').'-0001',
            'reporter_id' => $pelapor1->id,
            'assignee_id' => $petugas1->id,
            'category_id' => $catSiakad->id,
            'title' => 'Portal SIAKAD tidak dapat diakses seluruh mahasiswa saat KRS',
            'description' => 'Halaman login menampilkan galat 503 sejak pukul 08.00 WIB sehingga proses pengisian KRS terhambat.',
            'impact' => 3,
            'urgency' => 2,
            'priority_score' => $calc1['score'],
            'priority_level' => $calc1['level'],
            'status' => Ticket::STATUS_IN_PROGRESS,
            'sla_deadline_at' => $calc1['sla_deadline_at'], // sudah lewat 2 jam
            'is_escalated' => false, // akan otomatis tereskalasi & naik ke Critical saat scheduler/dashboard dijalankan
            'created_at' => $createdAt1,
            'updated_at' => $createdAt1,
        ]);

        TicketLog::create([
            'ticket_id' => $ticket1->id,
            'actor_id' => $pelapor1->id,
            'action' => 'created',
            'old_value' => null,
            'new_value' => Ticket::STATUS_OPEN,
            'note' => sprintf('Tiket dibuat (ref. SLA %d jam). Prioritas HIGH (skor 6) → target SLA %d jam.', $catSiakad->default_sla_hours, $calc1['sla_hours']),
            'created_at' => $createdAt1,
        ]);
        TicketLog::create([
            'ticket_id' => $ticket1->id,
            'actor_id' => $koordinator->id,
            'action' => 'triaged',
            'old_value' => Ticket::STATUS_OPEN,
            'new_value' => Ticket::STATUS_TRIAGED,
            'note' => 'Ditugaskan ke Petugas Teknis 01 untuk penanganan darurat.',
            'created_at' => $createdAt1->copy()->addMinutes(15),
        ]);
        TicketResponse::create([
            'ticket_id' => $ticket1->id,
            'user_id' => $petugas1->id,
            'message' => 'Sedang dilakukan pengecekan beban koneksi basis data pada server portal.',
            'is_internal_note' => false,
            'created_at' => $createdAt1->copy()->addMinutes(30),
            'updated_at' => $createdAt1->copy()->addMinutes(30),
        ]);

        // 2. Tiket Lapor (Open) — Baru masuk, menunggu triase (Jaringan ref. 8j x 0.5 = 4j)
        $catJaringan = $categories['Jaringan & Internet'];
        $createdAt2 = now()->subMinutes(40);
        $calc2 = $calculator->calculate(3, 2, $createdAt2, $catJaringan->default_sla_hours);
        $ticket2 = Ticket::create([
            'ticket_code' => 'HD-'.now()->format('Y').'-0002',
            'reporter_id' => $pelapor2->id,
            'assignee_id' => null,
            'category_id' => $catJaringan->id,
            'title' => 'Akses Wi-Fi di Laboratorium Komputer 2 sering terputus',
            'description' => 'Koneksi nirkabel terputus setiap 10 menit pada saat praktikum pemrograman berlangsung.',
            'impact' => 3,
            'urgency' => 2,
            'priority_score' => $calc2['score'],
            'priority_level' => $calc2['level'],
            'status' => Ticket::STATUS_OPEN,
            'sla_deadline_at' => $calc2['sla_deadline_at'],
            'is_escalated' => false,
            'created_at' => $createdAt2,
            'updated_at' => $createdAt2,
        ]);

        TicketLog::create([
            'ticket_id' => $ticket2->id,
            'actor_id' => $pelapor2->id,
            'action' => 'created',
            'old_value' => null,
            'new_value' => Ticket::STATUS_OPEN,
            'note' => 'Tiket baru dibuat dengan prioritas HIGH (skor 6).',
            'created_at' => $createdAt2,
        ]);

        // 3. Tiket Triase Prioritas — Menunggu penanganan petugas (Fasilitas ref. 24j x 1.0 = 24j)
        $catFasilitas = $categories['Fasilitas & Perangkat Lab'];
        $createdAt3 = now()->subHours(2);
        $calc3 = $calculator->calculate(2, 2, $createdAt3, $catFasilitas->default_sla_hours);
        $ticket3 = Ticket::create([
            'ticket_code' => 'HD-'.now()->format('Y').'-0003',
            'reporter_id' => $pelapor1->id,
            'assignee_id' => $petugas2->id,
            'category_id' => $catFasilitas->id,
            'title' => 'Proyektor Ruang Kuliah B204 redup dan kabel HDMI longgar',
            'description' => 'Tampilan layar berkedip saat disambungkan ke laptop pengajar.',
            'impact' => 2,
            'urgency' => 2,
            'priority_score' => $calc3['score'],
            'priority_level' => $calc3['level'],
            'status' => Ticket::STATUS_TRIAGED,
            'sla_deadline_at' => $calc3['sla_deadline_at'],
            'is_escalated' => false,
            'created_at' => $createdAt3,
            'updated_at' => $createdAt3,
        ]);

        TicketLog::create([
            'ticket_id' => $ticket3->id,
            'actor_id' => $pelapor1->id,
            'action' => 'created',
            'old_value' => null,
            'new_value' => Ticket::STATUS_OPEN,
            'note' => 'Tiket dibuat dengan prioritas MEDIUM (skor 4).',
            'created_at' => $createdAt3,
        ]);
        TicketLog::create([
            'ticket_id' => $ticket3->id,
            'actor_id' => $koordinator->id,
            'action' => 'triaged',
            'old_value' => Ticket::STATUS_OPEN,
            'new_value' => Ticket::STATUS_TRIAGED,
            'note' => 'Ditugaskan ke Petugas Teknis 02.',
            'created_at' => $createdAt3->copy()->addMinutes(20),
        ]);

        // 4. Tiket Selesai (Resolved) — Siap dikunci oleh koordinator (Admin ref. 48j x 1.5 = 72j)
        $catAdmin = $categories['Administrasi & Surat Layanan'];
        $createdAt4 = now()->subHours(10);
        $calc4 = $calculator->calculate(2, 1, $createdAt4, $catAdmin->default_sla_hours);
        $ticket4 = Ticket::create([
            'ticket_code' => 'HD-'.now()->format('Y').'-0004',
            'reporter_id' => $pelapor2->id,
            'assignee_id' => $petugas1->id,
            'category_id' => $catAdmin->id,
            'title' => 'Permintaan reset akun email institusi simulasi',
            'description' => 'Tidak dapat menerima kode verifikasi karena kata sandi kedaluwarsa.',
            'impact' => 2,
            'urgency' => 1,
            'priority_score' => $calc4['score'],
            'priority_level' => $calc4['level'],
            'status' => Ticket::STATUS_RESOLVED,
            'sla_deadline_at' => $calc4['sla_deadline_at'],
            'is_escalated' => false,
            'resolved_at' => now()->subHours(2),
            'resolution_note' => 'Kata sandi sementara telah dibuat dan pelapor sudah berhasil login kembali.',
            'created_at' => $createdAt4,
            'updated_at' => now()->subHours(2),
        ]);

        TicketLog::create([
            'ticket_id' => $ticket4->id,
            'actor_id' => $petugas1->id,
            'action' => 'resolved',
            'old_value' => Ticket::STATUS_IN_PROGRESS,
            'new_value' => Ticket::STATUS_RESOLVED,
            'note' => 'Penanganan selesai sesuai SLA.',
            'created_at' => now()->subHours(2),
        ]);

        // 5. Tiket Terkunci (Locked) — Bukti arsip akhir tidak dapat diubah
        $createdAt5 = now()->subDays(2);
        $calc5 = $calculator->calculate(1, 1, $createdAt5, $catFasilitas->default_sla_hours);
        $ticket5 = Ticket::create([
            'ticket_code' => 'HD-'.now()->format('Y').'-0005',
            'reporter_id' => $pelapor1->id,
            'assignee_id' => $petugas2->id,
            'category_id' => $catFasilitas->id,
            'title' => 'Penggantian mouse rusak pada PC nomor 12 Lab Dasar',
            'description' => 'Tombol klik kiri mouse tidak merespons saat digunakan.',
            'impact' => 1,
            'urgency' => 1,
            'priority_score' => $calc5['score'],
            'priority_level' => $calc5['level'],
            'status' => Ticket::STATUS_LOCKED,
            'sla_deadline_at' => $calc5['sla_deadline_at'],
            'is_escalated' => false,
            'resolved_at' => now()->subDay(),
            'locked_at' => now()->subHours(18),
            'resolution_note' => 'Unit mouse telah diganti dengan perangkat cadangan yang berfungsi normal.',
            'created_at' => $createdAt5,
            'updated_at' => now()->subHours(18),
        ]);

        TicketLog::create([
            'ticket_id' => $ticket5->id,
            'actor_id' => $koordinator->id,
            'action' => 'locked',
            'old_value' => Ticket::STATUS_RESOLVED,
            'new_value' => Ticket::STATUS_LOCKED,
            'note' => 'Tiket diverifikasi selesai dan dikunci untuk arsip.',
            'created_at' => now()->subHours(18),
        ]);
    }
}
