<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::insert([
            [
                'icon' => '🌸',
                'title' => 'Mengenal Siklus Menstruasi',
                'description' => 'Memahami siklus menstruasi dan perubahan yang terjadi pada tubuh.',
                'content' => 'Siklus menstruasi adalah proses alami yang terjadi pada tubuh perempuan sebagai bagian dari sistem reproduksi. Siklus ini dihitung dari hari pertama menstruasi hingga hari pertama menstruasi berikutnya. Siklus menstruasi melibatkan perubahan hormon yang memengaruhi kondisi tubuh. Setiap orang dapat memiliki panjang siklus yang berbeda.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => '🩸',
                'title' => 'Fase Menstruasi',
                'description' => 'Mengenal tahapan yang terjadi selama siklus menstruasi.',
                'content' => 'Siklus menstruasi terdiri dari beberapa fase, yaitu fase menstruasi, fase folikular, ovulasi, dan fase luteal. Setiap fase melibatkan perubahan hormon dan kondisi tubuh yang berbeda. Perubahan ini merupakan bagian alami dari siklus reproduksi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => '💗',
                'title' => 'Mengenal PMS',
                'description' => 'Memahami perubahan fisik dan emosional sebelum menstruasi.',
                'content' => 'PMS atau Premenstrual Syndrome merupakan kumpulan gejala yang dapat dialami sebelum menstruasi. Gejalanya dapat berupa perubahan suasana hati, rasa lelah, kram, nyeri pada payudara, dan perubahan nafsu makan. Gejala setiap orang berbeda dan tidak selalu muncul setiap siklus.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => '🫧',
                'title' => 'Kebersihan Organ Reproduksi',
                'description' => 'Menjaga kebersihan diri selama menstruasi.',
                'content' => 'Menjaga kebersihan organ reproduksi penting untuk membantu mencegah iritasi dan infeksi. Ganti pembalut secara berkala, cuci tangan sebelum dan sesudah mengganti pembalut, serta bersihkan area genital dengan air bersih. Hindari penggunaan produk berpewangi pada area genital.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => '🌷',
                'title' => 'Mengenali Masa Subur',
                'description' => 'Mempelajari ovulasi dan perkiraan masa subur.',
                'content' => 'Masa subur berkaitan dengan ovulasi, yaitu saat ovarium melepaskan sel telur. Ovulasi biasanya terjadi sekitar pertengahan siklus, tetapi waktunya dapat berubah. Perkiraan masa subur berdasarkan kalender tidak selalu akurat, terutama jika siklus menstruasi tidak teratur.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => '🩺',
                'title' => 'Kapan Harus ke Tenaga Kesehatan?',
                'description' => 'Mengenali kondisi menstruasi yang perlu diperiksakan.',
                'content' => 'Konsultasikan kondisi menstruasi kepada tenaga kesehatan jika mengalami nyeri yang mengganggu aktivitas, perdarahan sangat banyak, menstruasi berlangsung terlalu lama, siklus yang sangat tidak teratur, atau perubahan yang terasa tidak biasa. Pemeriksaan dapat membantu mengetahui penyebab dan penanganan yang sesuai.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}