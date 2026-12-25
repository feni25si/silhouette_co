<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            [
                'slug' => 'personal-style',
                'category' => 'Tips Fashion',
                'title' => 'Menemukan Gaya Berpakaian yang Sesuai dengan Dirimu',
                'date' => '2026-12-13',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b',
                'content' => 'Temukan gaya berpakaian yang mencerminkan kepribadianmu melalui pilihan warna, model, dan potongan pakaian yang tepat. Pilih pakaian yang membuatmu nyaman dan percaya diri.',
            ],
            [
                'slug' => 'fabric-guide',
                'category' => 'Panduan Kain',
                'title' => 'Cara Memilih Kain yang Tepat untuk Pakaian',
                'date' => '2026-12-13',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64',
                'content' => 'Memilih kain yang tepat merupakan langkah penting sebelum memutuskan untuk membuat pakaian, perlengkapan rumah tangga, atau produk tekstil lainnya. Kain yang baik tidak hanya memberikan kenyamanan, tetapi juga meningkatkan daya tahan serta tampilan produk.

                Berikut adalah beberapa tips memilih kain yang baik:

                1. Perhatikan bahan dasar kain.
                2. Periksa kerapatan serat kain.
                3. Kenali tekstur kain.
                4. Perhatikan daya tahan warna.
                5. Sesuaikan kain dengan fungsi pakaian.',
                            ],
                            [
                                'slug' => 'custom-tailoring',
                                'category' => 'Tips Menjahit',
                                'title' => 'Keistimewaan Pakaian dengan Jahitan Custom',
                                'date' => '2026-12-13',
                                'image' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b',
                                'content' => 'Pakaian custom memberikan kesempatan untuk menentukan desain, ukuran, dan detail sesuai keinginan. Dengan jahitan yang disesuaikan, pakaian dapat memberikan kenyamanan dan tampilan yang lebih personal.',
                            ],
                        ];

        foreach ($artikels as $data) {
            Artikel::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'category' => $data['category'],
                    'image' => $data['image'],
                    'content' => $data['content'],
                    'published_at' => $data['date'],
                    'is_published' => true,
                ]
            );
        }
    }
}
