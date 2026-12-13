<?php

namespace App\Http\Controllers;

use App\Models\InvitationTemplate;
use Illuminate\Support\Facades\Storage;

class InvitationTemplateController extends Controller
{
    // Mengambil seluruh template aktif dari database
    private function getTemplates()
    {
        $defaults = collect(
            config('satumasa_template', [])
        )->keyBy('id');

        return InvitationTemplate::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function ($item) use ($defaults) {

                // Mempertahankan konfigurasi desain lama
                $legacyId = $item->slug === 'sweet-seventeen-flora'
                    ? 'sweet-seventeen'
                    : $item->slug;

                $default = $defaults->get($legacyId, []);

                // Menyesuaikan kategori database dengan filter frontend
                $categorySlug = match ($item->category) {
                    'acara-sekolah' => 'sekolah',
                    default => $item->category,
                };

                $categoryName = match ($item->category) {
                    'pernikahan' => 'Pernikahan',
                    'ulang-tahun' => 'Ulang Tahun',
                    'wisuda' => 'Wisuda',
                    'acara-sekolah' => 'Acara Sekolah',
                    'corporate' => 'Corporate',
                    'lamaran' => 'Lamaran',
                    default => 'Lainnya',
                };

                // Menggunakan gambar admin jika tersedia
                $imageUrl = asset(
                    'image/undangan/' .
                    ($default['image'] ?? 'banner-undangan.webp')
                );

                if (
                    $item->thumbnail &&
                    Storage::disk('public')->exists($item->thumbnail)
                ) {
                    $imageUrl = Storage::disk('public')
                        ->url($item->thumbnail);
                }

                return [
                    'id' => $item->slug,
                    'name' => $item->name,
                    'category' => $categoryName,
                    'slug' => $categorySlug,
                    'price' => (float) $item->price,
                    'description' => $item->description ?? '',
                    'image' => $default['image'] ?? 'banner-undangan.webp',
                    'image_url' => $imageUrl,
                    'code' => $default['code'] ?? 'Nama Acara',
                    'style' => $default['style'] ?? 'floral',
                    'label' => $default['label'] ?? 'You Are Invited',
                    'preview_url' => $item->preview_url,
                ];
            });
    }

    // Halaman katalog undangan
    public function index()
    {
        return view('pages.undangan', [
            'templates' => $this->getTemplates(),
        ]);
    }

    // Halaman detail undangan
    public function show(string $slug)
    {
        $templates = $this->getTemplates();

        $template = $templates->firstWhere('id', $slug);

        // Mempertahankan akses melalui URL Sweet Seventeen lama
        if (!$template && $slug === 'sweet-seventeen') {
            $template = $templates->firstWhere(
                'id',
                'sweet-seventeen-flora'
            );
        }

        abort_unless($template, 404);

        return view('pages.detail-undangan', [
            'template' => $template,
            'templates' => $templates,
        ]);
    }
}