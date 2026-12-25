<?php

namespace Database\Seeders;

use App\Models\Catalog;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kebaya Modern',
                'category' => 'Kebaya',
                'description' => 'Kebaya modern dengan desain elegan yang dapat disesuaikan dengan kebutuhan dan ukuran tubuh.',
                'price' => 450000,
                'material' => 'Brokat dan furing',
                'production_time' => '7-14 hari',
                'colors' => [
                    ['nama' => 'Dusty Pink', 'kode' => '#D9B9B3'],
                    ['nama' => 'Cream', 'kode' => '#F5E6CC'],
                    ['nama' => 'Maroon', 'kode' => '#800000'],
                ],
                'measurements' => [
                    ['name' => 'lingkar_dada', 'label' => 'Lingkar Dada'],
                    ['name' => 'lingkar_pinggang', 'label' => 'Lingkar Pinggang'],
                    ['name' => 'lingkar_pinggul', 'label' => 'Lingkar Pinggul'],
                    ['name' => 'lebar_bahu', 'label' => 'Lebar Bahu'],
                    ['name' => 'panjang_baju', 'label' => 'Panjang Kebaya'],
                    ['name' => 'panjang_lengan', 'label' => 'Panjang Lengan'],
                ],
            ],
            [
                'name' => 'Dress Custom',
                'category' => 'Dress',
                'description' => 'Dress wanita dengan model anggun untuk acara formal maupun kasual.',
                'price' => 375000,
                'material' => 'Katun premium',
                'production_time' => '7-12 hari',
                'colors' => [
                    ['nama' => 'Black', 'kode' => '#000000'],
                    ['nama' => 'Sage Green', 'kode' => '#9CAF88'],
                    ['nama' => 'Lavender', 'kode' => '#B57EDC'],
                ],
                'measurements' => [
                    ['name' => 'lingkar_dada', 'label' => 'Lingkar Dada'],
                    ['name' => 'lingkar_pinggang', 'label' => 'Lingkar Pinggang'],
                    ['name' => 'lingkar_pinggul', 'label' => 'Lingkar Pinggul'],
                    ['name' => 'lebar_bahu', 'label' => 'Lebar Bahu'],
                    ['name' => 'panjang_dress', 'label' => 'Panjang Dress'],
                    ['name' => 'panjang_lengan', 'label' => 'Panjang Lengan'],
                ],
            ],
            [
                'name' => 'Gamis Elegan',
                'category' => 'Gamis',
                'description' => 'Gamis dengan potongan sederhana dan elegan, cocok untuk berbagai acara.',
                'price' => 400000,
                'material' => 'Wollycrepe',
                'production_time' => '7-14 hari',
                'colors' => [
                    ['nama' => 'Navy', 'kode' => '#000080'],
                    ['nama' => 'Milo', 'kode' => '#A0785A'],
                    ['nama' => 'Sage', 'kode' => '#9CAF88'],
                ],
                'measurements' => [
                    ['name' => 'lingkar_dada', 'label' => 'Lingkar Dada'],
                    ['name' => 'lingkar_pinggang', 'label' => 'Lingkar Pinggang'],
                    ['name' => 'lingkar_pinggul', 'label' => 'Lingkar Pinggul'],
                    ['name' => 'lebar_bahu', 'label' => 'Lebar Bahu'],
                    ['name' => 'panjang_gamis', 'label' => 'Panjang Gamis'],
                    ['name' => 'panjang_lengan', 'label' => 'Panjang Lengan'],
                ],
            ],
            [
                'name' => 'Rok Wanita',
                'category' => 'Rok',
                'description' => 'Rok wanita dengan desain minimalis yang nyaman digunakan sehari-hari.',
                'price' => 200000,
                'material' => 'Katun twill',
                'production_time' => '5-10 hari',
                'colors' => [
                    ['nama' => 'Black', 'kode' => '#000000'],
                    ['nama' => 'Beige', 'kode' => '#D8C3A5'],
                    ['nama' => 'Brown', 'kode' => '#8B4513'],
                ],
                'measurements' => [
                    ['name' => 'lingkar_pinggang', 'label' => 'Lingkar Pinggang'],
                    ['name' => 'lingkar_pinggul', 'label' => 'Lingkar Pinggul'],
                    ['name' => 'panjang_rok', 'label' => 'Panjang Rok'],
                ],
            ],
            [
                'name' => 'Blouse Casual',
                'category' => 'Blouse',
                'description' => 'Blouse casual dengan model simpel dan nyaman untuk aktivitas sehari-hari.',
                'price' => 225000,
                'material' => 'Katun rayon',
                'production_time' => '5-10 hari',
                'colors' => [
                    ['nama' => 'White', 'kode' => '#FFFFFF'],
                    ['nama' => 'Dusty Pink', 'kode' => '#D9B9B3'],
                    ['nama' => 'Baby Blue', 'kode' => '#89CFF0'],
                ],
                'measurements' => [
                    ['name' => 'lingkar_dada', 'label' => 'Lingkar Dada'],
                    ['name' => 'lingkar_pinggang', 'label' => 'Lingkar Pinggang'],
                    ['name' => 'lebar_bahu', 'label' => 'Lebar Bahu'],
                    ['name' => 'panjang_baju', 'label' => 'Panjang Blouse'],
                    ['name' => 'panjang_lengan', 'label' => 'Panjang Lengan'],
                ],
            ],
            [
                'name' => 'Setelan Wanita',
                'category' => 'Setelan',
                'description' => 'Setelan atasan dan bawahan dengan desain serasi untuk tampilan yang rapi dan elegan.',
                'price' => 550000,
                'material' => 'Linen premium',
                'production_time' => '10-14 hari',
                'colors' => [
                    ['nama' => 'Cream', 'kode' => '#F5E6CC'],
                    ['nama' => 'Olive', 'kode' => '#808000'],
                    ['nama' => 'Black', 'kode' => '#000000'],
                ],
                'measurements' => [
                    ['name' => 'lingkar_dada', 'label' => 'Lingkar Dada'],
                    ['name' => 'lingkar_pinggang', 'label' => 'Lingkar Pinggang'],
                    ['name' => 'lingkar_pinggul', 'label' => 'Lingkar Pinggul'],
                    ['name' => 'lebar_bahu', 'label' => 'Lebar Bahu'],
                    ['name' => 'panjang_atasan', 'label' => 'Panjang Atasan'],
                    ['name' => 'panjang_lengan', 'label' => 'Panjang Lengan'],
                    ['name' => 'panjang_celana', 'label' => 'Panjang Celana'],
                ],
            ],
        ];

        foreach ($products as $item) {
            $catalog = Catalog::updateOrCreate(
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                ],
                [
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'image' => null,
                    'service_type' => 'Jahit Custom',
                    'material' => $item['material'],
                    'production_time' => $item['production_time'],
                    'discount_price' => null,
                    'promo_start' => null,
                    'promo_end' => null,
                    'is_promo' => false,
                    'is_active' => true,
                ]
            );

            foreach ($item['colors'] as $color) {
                $catalog->colors()->updateOrCreate(
                    ['color_name' => $color['nama']],
                    ['color_code' => $color['kode']]
                );
            }

            foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size) {
                $catalog->sizeCharts()->updateOrCreate(
                    ['size_label' => $size],
                    ['measurements' => null]
                );
            }

            foreach ($item['measurements'] as $index => $measurement) {
                $catalog->measurements()->updateOrCreate(
                    ['measurement_name' => $measurement['name']],
                    [
                        'measurement_label' => $measurement['label'],
                        'unit' => 'cm',
                        'is_required' => true,
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }
    }
}
