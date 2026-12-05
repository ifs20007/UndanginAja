<?php

namespace Database\Seeders;

use App\Enums\GuestAttendance;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationGallery;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;

class RealisticDemoInvitationSeeder extends Seeder
{
    /**
     * Seed a realistic flagship invitation for end-to-end testing.
     */
    public function run(): void
    {
        $owner = User::where('email', 'admin@undanginaja.com')->first()
            ?? User::first();

        if (! $owner) {
            return;
        }

        $template = Template::where('slug', 'ethereal-ivory-champagne')->first()
            ?? Template::first();

        $invitation = Invitation::withTrashed()->updateOrCreate(
            ['slug' => 'raka-dan-alya'],
            [
                'user_id' => $owner->id,
                'template_id' => $template?->id,
                'groom_name' => 'Raka Pratama, S.T.',
                'bride_name' => 'Alya Kusuma Putri, S.Psi.',
                'event_date' => now()->addMonths(2)->format('Y-m-d'),
                'event_time' => '08:00:00',
                'venue_name' => 'The Tribrata Darmawangsa',
                'venue_address' => 'Jl. Darmawangsa III No. 2, Kebayoran Baru, Jakarta Selatan 12160',
                'google_maps_url' => 'https://maps.google.com/?q=The+Tribrata+Darmawangsa+Jakarta',
                'live_streaming_url' => 'https://www.youtube.com/live/raka-alya-wedding',
                'music_url' => 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-28.mp3',
                'dresscode' => 'Ivory, Champagne, Warm Taupe, Olive Sage, atau Batik Formal',
                'custom_font' => 'Cormorant Garamond',
                'message' => 'Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami dan memberikan doa restu bagi langkah baru yang akan kami tempuh bersama.',
                'love_stories' => [
                    [
                        'date' => 'Agustus 2021',
                        'title' => 'Pertemuan Pertama di Seminar Kampus',
                        'story' => 'Kami bertemu tanpa rencana dalam seminar arsitektur dan psikologi ruang di Jakarta. Obrolan ringan sepulang acara berlanjut di kedai kopi seberang kampus, menjadi awal dari percakapan panjang yang terasa akrab.',
                    ],
                    [
                        'date' => 'Maret 2022',
                        'title' => 'Tumbuh Bersama dalam Keseharian',
                        'story' => 'Menjalani proyek dan kesibukan masing-masing justru mengajarkan kami arti saling mendengar. Dari perjalanan akhir pekan ke Bandung hingga diskusi larut malam, kami belajar bahwa ketenangan datang saat saling menjaga.',
                    ],
                    [
                        'date' => 'Oktober 2024',
                        'title' => 'Lamaran Hangat Bersama Keluarga',
                        'story' => 'Di kediaman keluarga Alya, dua keluarga besar dipertemukan dalam suasana hangat dan sederhana. Niat baik kami diikat dengan doa bersama agar segala persiapan berjalan lancar.',
                    ],
                    [
                        'date' => 'Hari Ini',
                        'title' => 'Menuju Babak Baru Pernikahan',
                        'story' => 'Kini kami bersiap mengucap janji suci di hadapan keluarga dan sahabat terdekat. Kehadiran serta doa restu Bapak/Ibu menjadi kado terindah bagi langkah awal rumah tangga kami.',
                    ],
                ],
                'theme_config' => [
                    'groom_nickname' => 'Raka',
                    'groom_order' => 'Putra pertama dari',
                    'groom_father' => 'Bapak Hendra Wijaya',
                    'groom_mother' => 'Ibu Ratna Sari',
                    'groom_instagram' => '@rakapratama',
                    'bride_nickname' => 'Alya',
                    'bride_order' => 'Putri kedua dari',
                    'bride_father' => 'Bapak Budi Santoso',
                    'bride_mother' => 'Ibu Dewi Lestari',
                    'bride_instagram' => '@alyakusuma',
                    'akad_time' => '08:00 - 10:00 WIB',
                    'resepsi_time' => '11:00 - 14:00 WIB',
                    'dresscode_swatches' => ['#FAF7F2', '#D9C5A0', '#A89886', '#6F806E'],
                    'bank_accounts' => [
                        [
                            'bank_name' => 'Bank Central Asia (BCA)',
                            'account_number' => '5271048821',
                            'account_holder' => 'Raka Pratama',
                        ],
                        [
                            'bank_name' => 'Bank Mandiri',
                            'account_number' => '1240009834112',
                            'account_holder' => 'Alya Kusuma Putri',
                        ],
                    ],
                ],
                'is_published' => true,
                'deleted_at' => null,
            ]
        );

        // Seed gallery items only if empty so re-seeding stays idempotent
        if ($invitation->galleries()->count() === 0) {
            $galleryItems = [
                ['image_path' => 'demo/raka-alya-01.svg', 'caption' => 'Sesi Prewedding di Kebun Raya Bogor', 'order' => 1],
                ['image_path' => 'demo/raka-alya-02.svg', 'caption' => 'Potret Klasik Bernuansa Ivory', 'order' => 2],
                ['image_path' => 'demo/raka-alya-03.svg', 'caption' => 'Momen Lamaran di Bandung', 'order' => 3],
                ['image_path' => 'demo/raka-alya-04.svg', 'caption' => 'Senja Bersama di Darmawangsa', 'order' => 4],
                ['image_path' => 'demo/raka-alya-05.svg', 'caption' => 'Detail Cincin dan Rangkaian Bunga', 'order' => 5],
                ['image_path' => 'demo/raka-alya-06.svg', 'caption' => 'Menuju Hari Bahagia', 'order' => 6],
            ];

            foreach ($galleryItems as $item) {
                InvitationGallery::create([
                    'invitation_id' => $invitation->id,
                    'image_path' => $item['image_path'],
                    'caption' => $item['caption'],
                    'order' => $item['order'],
                ]);
            }
        }

        // Seed realistic guest RSVPs & wishes idempotently
        if ($invitation->guests()->count() === 0) {
            $sampleGuests = [
                [
                    'name' => 'Dr. Andi Wijaya & Keluarga',
                    'phone' => '081288112201',
                    'attendance' => GuestAttendance::Confirmed,
                    'message' => 'Selamat menempuh hidup baru Raka dan Alya. Semoga menjadi keluarga yang sakinah, mawaddah, warahmah, serta selalu dipenuhi berkah.',
                    'hours_ago' => 2,
                ],
                [
                    'name' => 'Nadia Kartika',
                    'phone' => '081390441122',
                    'attendance' => GuestAttendance::Confirmed,
                    'message' => 'Ikut terharu membaca cerita perjalanan kalian dari seminar kampus sampai pelaminan. InsyaAllah hadir di sesi resepsi!',
                    'hours_ago' => 5,
                ],
                [
                    'name' => 'Dimas Saputra',
                    'phone' => '081122334455',
                    'attendance' => GuestAttendance::Confirmed,
                    'message' => 'Barakallahu lakuma wa baraka alaikuma. Lancar terus persiapan menuju hari H, bro Raka!',
                    'hours_ago' => 9,
                ],
                [
                    'name' => 'Rina & Fajar',
                    'phone' => '085677889900',
                    'attendance' => GuestAttendance::Confirmed,
                    'message' => 'Selamat ya Alya dan Raka! Sampai bertemu di The Tribrata, siap pakai dresscode champagne.',
                    'hours_ago' => 14,
                ],
                [
                    'name' => 'Bapak H. Suryadi',
                    'phone' => '081210009988',
                    'attendance' => GuestAttendance::Confirmed,
                    'message' => 'Semoga Allah senantiasa menyatukan kalian berdua dalam kebaikan dan melimpahkan kebahagiaan.',
                    'hours_ago' => 24,
                ],
                [
                    'name' => 'Putri Maharani',
                    'phone' => '081900223344',
                    'attendance' => GuestAttendance::Pending,
                    'message' => 'Masih menyesuaikan jadwal dinas luar kota, semoga bisa menyempatkan hadir di resepsi siang. Doa terbaik selalu untuk kalian!',
                    'hours_ago' => 30,
                ],
                [
                    'name' => 'Kevin Prakoso',
                    'phone' => '081234556677',
                    'attendance' => GuestAttendance::Declined,
                    'message' => 'Mohon maaf belum bisa hadir langsung karena sedang studi di luar negeri. Pasti ikut menyaksikan lewat live streaming. Bahagia selalu!',
                    'hours_ago' => 42,
                ],
                [
                    'name' => 'Tante Yuni & Om Bambang',
                    'phone' => '081311229988',
                    'attendance' => GuestAttendance::Confirmed,
                    'message' => 'Alhamdulillah, selamat untuk Mas Raka dan Mbak Alya. InsyaAllah sekeluarga hadir sejak Akad Nikah.',
                    'hours_ago' => 50,
                ],
            ];

            foreach ($sampleGuests as $guest) {
                Guest::create([
                    'invitation_id' => $invitation->id,
                    'name' => $guest['name'],
                    'phone' => $guest['phone'],
                    'attendance' => $guest['attendance'],
                    'message' => $guest['message'],
                    'responded_at' => now()->subHours($guest['hours_ago']),
                ]);
            }
        }
    }
}
