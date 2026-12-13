<?php

namespace Database\Seeders;

use App\Models\InvitationTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvitationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = config('satumasa_template', []);
        $disk = Storage::disk('public');

        // Memastikan seluruh gambar sumber tersedia
        foreach ($templates as $template) {
            $source = public_path(
                'image/undangan/' . $template['image']
            );

            if (!is_file($source)) {
                throw new \RuntimeException(
                    'Gambar tidak ditemukan: ' . $source
                );
            }
        }

        DB::transaction(function () use ($templates, $disk) {

            foreach ($templates as $template) {

                // Menyesuaikan kategori dengan Filament
                $category = match ($template['slug']) {
                    'sekolah' => 'acara-sekolah',
                    default => $template['slug'],
                };

                $slug = $template['id'];

                // Mempertahankan Sweet Seventeen lama
                if ($slug === 'sweet-seventeen') {
                    $existing = InvitationTemplate::where(
                        'slug',
                        'sweet-seventeen-flora'
                    )->first();

                    if ($existing) {
                        $slug = $existing->slug;
                    }
                }

                // Menyalin gambar ke penyimpanan Filament
                $source = public_path(
                    'image/undangan/' . $template['image']
                );

                $thumbnail = 'invitation-templates/'
                    . $template['image'];

                if (!$disk->exists($thumbnail)) {
                    if (!$disk->put(
                        $thumbnail,
                        file_get_contents($source)
                    )) {
                        throw new \RuntimeException(
                            'Gagal menyimpan: ' . $thumbnail
                        );
                    }
                }

                // Menambahkan template tanpa menimpa data lama
                $record = InvitationTemplate::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $template['name'],
                        'category' => $category,
                        'description' => $template['description'],
                        'price' => $template['price'],
                        'thumbnail' => $thumbnail,
                        'preview_url' => null,
                        'is_active' => true,
                    ]
                );

                // Melengkapi gambar template lama jika kosong
                if (empty($record->thumbnail)) {
                    $record->update([
                        'thumbnail' => $thumbnail,
                    ]);
                }
            }
        });
    }
}