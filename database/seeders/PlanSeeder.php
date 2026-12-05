<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'price' => 0,
                'features' => [
                    '1 Undangan Aktif',
                    'Template Dasar',
                    'RSVP Teks Standar (Hadir/Tidak)',
                    'Galeri Foto Terbatas (3 Foto)',
                    'Countdown Timer Standar',
                    'Share WhatsApp Manual',
                ],
                'max_invitations' => 1,
                'wa_blast_quota' => 0,
                'is_popular' => false,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price' => 99000,
                'features' => [
                    'Kuota 5 Undangan Aktif',
                    'Seluruh Katalog Tema (termasuk Ethereal Ivory)',
                    'Amplop Digital (Multi-Rekening & E-Wallet)',
                    'Pustaka Musik Instrumental & Custom MP3',
                    'Tautan Live Streaming (YouTube / IG / TikTok)',
                    'Panduan Busana (Dresscode) & Kustomisasi Font',
                    'Ekspor Daftar Tamu CSV & Statistik Kehadiran',
                    'Generator Tautan Personal Nama Tamu',
                ],
                'max_invitations' => 5,
                'wa_blast_quota' => 0,
                'is_popular' => true,
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'price' => 249000,
                'features' => [
                    'Kuota Unlimited Undangan (hingga 999)',
                    'Galeri Foto Hingga 50 Foto per Undangan',
                    'White Label (Tanpa Kredit Platform di Footer)',
                    'Linimasa Kisah Cinta (Love Story Timeline)',
                    'Asisten AI Perangkai Cerita Kisah Cinta',
                    'Seluruh Fitur Paket Pro',
                    'Dukungan Prioritas untuk WO & Agensi',
                ],
                'max_invitations' => 999,
                'wa_blast_quota' => 500,
                'is_popular' => false,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
