<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    /**
     * Display a listing of templates with category filter.
     */
    public function index(Request $request): View
    {
        $query = Template::query();

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $templates = $query->orderBy('is_premium')->orderBy('name')->get();

        $categories = [
            'elegant' => 'Elegant',
            'rustic' => 'Rustic',
            'modern' => 'Modern',
            'minimalist' => 'Minimalist',
        ];

        $userInvitations = auth()->user()->invitations()->select('id', 'groom_name', 'bride_name')->get();

        return view('templates.index', [
            'templates' => $templates,
            'categories' => $categories,
            'currentCategory' => $request->input('category'),
            'userInvitations' => $userInvitations,
            'canUsePremium' => auth()->user()->hasActiveSubscription(),
        ]);
    }

    /**
     * Display the template detail page with preview information.
     */
    public function show(Template $template): View
    {
        $dummyData = [
            'groom_name' => 'Wahyu Pratama',
            'bride_name' => 'Riski Rahmawati',
            'event_date' => now()->addMonths(2),
            'event_time' => '09:00',
            'venue_name' => 'Gedung Serbaguna Balai Kartini',
            'venue_address' => 'Jl. Gatot Subroto No. 123, Jakarta Selatan',
            'message' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai.',
        ];

        return view('templates.show', [
            'template' => $template,
            'dummyData' => $dummyData,
            'canUsePremium' => auth()->user()->hasActiveSubscription(),
        ]);
    }

    /**
     * Display the full interactive template preview page.
     */
    public function preview(Request $request, Template $template): View
    {
        $dummyInvitation = new Invitation([
            'slug' => 'preview-'.$template->slug,
            'groom_name' => 'Raka Pratama, S.T.',
            'bride_name' => 'Alya Kusuma Putri, S.Psi.',
            'event_date' => now()->addMonths(2),
            'event_time' => '08:00',
            'venue_name' => 'The Tribrata Darmawangsa',
            'venue_address' => 'Jl. Darmawangsa III No. 2, Kebayoran Baru, Jakarta Selatan',
            'google_maps_url' => 'https://maps.google.com/?q=The+Tribrata+Darmawangsa+Jakarta',
            'dresscode' => 'Ivory, Champagne, Warm Taupe, atau Batik Formal',
            'custom_font' => 'Cormorant Garamond',
            'message' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri dan memberikan doa restu pada acara pernikahan kami.',
            'love_stories' => [
                [
                    'date' => 'Agustus 2021',
                    'title' => 'Awal Pertemuan di Seminar Kampus',
                    'story' => 'Kami pertama kali berkenalan dalam diskusi desain ruang di Jakarta. Percakapan singkat setelah sesi tanya jawab berlanjut menjadi obrolan hangat yang tidak pernah kehabisan topik.',
                ],
                [
                    'date' => 'Februari 2023',
                    'title' => 'Menyamakan Langkah',
                    'story' => 'Dua tahun saling menemani dalam suka dan tantangan mengajarkan kami arti pulang. Kami sepakat melangkah lebih serius dan memperkenalkan keluarga masing-masing.',
                ],
                [
                    'date' => 'Juni 2025',
                    'title' => 'Hari Lamaran',
                    'story' => 'Dikelilingi keluarga tercinta di Bandung, niat baik kami diikat dalam sebuah lamaran sederhana yang hangat dan penuh syukur.',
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
        ]);
        $dummyInvitation->setRelation('template', $template);
        $dummyInvitation->setRelation('galleries', collect());

        $wishes = collect([
            (object) [
                'name' => 'Budi Santoso',
                'attendance' => 'confirmed',
                'message' => 'Selamat menempuh hidup baru Raka & Alya! Semoga menjadi keluarga yang sakinah mawaddah warahmah.',
                'responded_at' => now()->subHours(2),
                'created_at' => now()->subHours(2),
            ],
            (object) [
                'name' => 'Nadia Putri',
                'attendance' => 'confirmed',
                'message' => 'Turut berbahagia untuk kalian berdua. InsyaAllah hadir di sesi resepsi.',
                'responded_at' => now()->subDays(1),
                'created_at' => now()->subDays(1),
            ],
        ]);

        $guestStats = [
            'total' => 25,
            'confirmed' => 22,
            'declined' => 3,
        ];

        $rawGuestName = trim(strip_tags((string) $request->query('to', '')));
        $guestName = $rawGuestName !== '' ? mb_substr($rawGuestName, 0, 100) : 'Bapak/Ibu Tamu Undangan';

        return view($dummyInvitation->resolvePublicView(), [
            'invitation' => $dummyInvitation,
            'wishes' => $wishes,
            'guestStats' => $guestStats,
            'guestName' => $guestName,
            'isWhiteLabel' => false,
            'isPreview' => true,
        ]);
    }

    /**
     * Apply selected template to an invitation.
     */
    public function apply(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invitation_id' => 'required|exists:invitations,id',
            'template_id' => 'required|exists:templates,id',
        ]);

        $invitation = Invitation::findOrFail($validated['invitation_id']);

        if ($invitation->user_id !== auth()->id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $template = Template::findOrFail($validated['template_id']);

        if ($template->is_premium && ! auth()->user()->hasActiveSubscription()) {
            return back()->with('error', 'Template premium hanya untuk member Pro / Business. Silakan upgrade terlebih dahulu.');
        }

        $invitation->update(['template_id' => $template->id]);

        return redirect()->route('invitations.edit', $invitation)
            ->with('success', "Template '{$template->name}' berhasil diterapkan pada undangan Anda!");
    }
}
