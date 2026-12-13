<?php

namespace App\Http\Controllers;

class ArtikelController extends Controller
{
    private function articles()
    {
        return [
            'personal-style' => [
                'category' => 'Tips Fashion',
                'title' => 'Menemukan Gaya Berpakaian yang Sesuai dengan Dirimu',
                'date' => '13 Desember 2026',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b',
                'content' => 'Temukan gaya berpakaian yang mencerminkan kepribadianmu melalui pilihan warna, model, dan potongan pakaian yang tepat. Pilih pakaian yang membuatmu nyaman dan percaya diri.'
            ],

            'fabric-guide' => [
                'category' => 'Panduan Kain',
                'title' => 'Cara Memilih Kain yang Tepat untuk Pakaian',
                'date' => '13 Desember 2026',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64',
                'content' => 'Memilih kain yang tepat merupakan langkah penting sebelum memutuskan untuk membuat pakaian, perlengkapan rumah tangga, atau produk tekstil lainnya. Kain yang baik tidak hanya memberikan kenyamanan, tetapi juga meningkatkan daya tahan serta tampilan produk. Berikut adalah beberapa tips memilih kain yang baik:
                                
                                1. Perhatikan Bahan Dasar
                                    Bahan dasar kain menentukan kualitas dan kenyamanan penggunaannya. Misalnya, katun dikenal dingin dan menyerap keringat, sedangkan polyester lebih tahan lama dan mudah dirawat. Pastikan bahan sesuai dengan kebutuhan, apakah untuk pakaian sehari-hari, busana formal, atau perlengkapan rumah.
                                
                                2. Cek Kerapatan Serat
                                    Kain dengan serat yang rapat umumnya lebih kuat dan awet digunakan. Cara sederhana adalah dengan melihat kain ke arah cahaya, semakin rapat tenunannya, semakin tinggi kualitasnya.
                                
                                3. Perhatikan Tekstur dan Kenyamanan
                                    Kenyamanan saat menyentuh kain adalah faktor utama. Pilih kain yang lembut, tidak mudah menimbulkan iritasi, dan sesuai dengan tujuan penggunaannya.
                                
                                4. Pertimbangkan Daya Tahan Warna
                                    Kain berkualitas tinggi memiliki ketahanan warna yang baik, tidak mudah luntur meskipun sering dicuci atau terkena sinar matahari. Ini penting terutama untuk pakaian sehari-hari atau produk yang sering digunakan.
                                
                                5. Sesuaikan dengan Fungsi
                                    Setiap jenis kain memiliki keunggulan berbeda. Untuk pakaian olahraga misalnya, pilih kain dengan teknologi dry-fit atau bahan breathable. Untuk kebutuhan formal, pilih kain dengan tampilan elegan seperti viscose atau campuran katun premium.'
            ],

            'custom-tailoring' => [
                'category' => 'Tips Menjahit',
                'title' => 'Keistimewaan Pakaian dengan Jahitan Custom',
                'date' => '13 Desember 2026',
                'image' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b',
                'content' => 'Pakaian custom memberikan kesempatan untuk menentukan desain, ukuran, dan detail sesuai keinginan. Dengan jahitan yang disesuaikan, pakaian dapat memberikan kenyamanan dan tampilan yang lebih personal.'
            ],
        ];
    }

    public function index()
    {
        $articles = $this->articles();

        return view('artikel.index', compact('articles'));
    }

    public function show($slug)
    {
        $articles = $this->articles();

        if (!isset($articles[$slug])) {
            abort(404);
        }

        $article = $articles[$slug];

        return view('artikel.show', compact('article'));
    }
}
