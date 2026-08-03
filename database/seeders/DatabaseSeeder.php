<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default test user
        $user = User::factory()->create([
            'name' => 'Rahmad Wicaksono',
            'email' => 'rahmad@pengguna.com',
            'password' => bcrypt('password123'),
        ]);

        // Seed default recipes
        Recipe::create([
            'title' => 'Nasi Goreng Rice Cooker',
            'description' => 'Resep nasi goreng praktis tanpa wajan dan kompor, cukup pakai satu rice cooker saja. Rasa tetap gurih dan nikmat!',
            'ingredients' => [
                '2 porsi nasi dingin',
                '2 butir telur, dikocok lepas',
                '2 siung bawang putih, cincang halus',
                '2 siung bawang merah, iris tipis',
                '2 sdm kecap manis',
                '1 sdm saus tiram',
                '1 sdm margarin',
                'Garam & kaldu bubuk secukupnya'
            ],
            'steps' => [
                'Tekan tombol cook pada rice cooker, masukkan margarin dan tunggu hingga meleleh.',
                'Tumis bawang merah and bawang putih hingga harum langsung di dalam panci rice cooker.',
                'Masukkan telur kocok, orak-arik hingga setengah matang.',
                'Masukkan nasi dingin, kecap manis, saus tiram, garam, dan kaldu bubuk. Aduk hingga merata.',
                'Tutup rice cooker, biarkan proses cook selesai sekitar 5-10 menit. Sesekali aduk agar tidak gosong di bagian bawah.',
                'Nasi goreng rice cooker siap disajikan hangat.'
            ],
            'estimated_cost' => 8000,
            'cooking_time' => 15,
            'cooking_tool' => 'Rice Cooker',
            'nutritional_info' => [
                'calories' => '420 kkal',
                'protein' => '11g',
                'carbs' => '55g',
                'fat' => '14g'
            ],
            'is_ai_generated' => false,
            'user_id' => $user->user_id
        ]);

        Recipe::create([
            'title' => 'Sup Telur Tomat Cepat Saji',
            'description' => 'Sup hangat segar penolong saat lelah beraktivitas atau cuaca dingin. Murah meriah dan hanya butuh 10 menit.',
            'ingredients' => [
                '2 butir telur, kocok lepas',
                '1 buah tomat merah besar, potong dadu',
                '1 siung bawang putih, memarkan',
                '1 batang daun bawang, iris tipis',
                '500 ml air bersih',
                '1 sdt minyak wijen (opsional)',
                'Garam, merica bubuk, dan kaldu bubuk secukupnya'
            ],
            'steps' => [
                'Tumis bawang putih dalam wajan atau panci dengan sedikit minyak/margarin hingga harum.',
                'Masukkan potongan tomat merah, tumis sebentar hingga tomat agak layu dan mengeluarkan jus.',
                'Tuang air bersih ke dalam panci, masak hingga mendidih.',
                'Kecilkan api, tuangkan kocokan telur secara perlahan sambil kuah sup diaduk melingkar perlahan agar terbentuk serabut telur.',
                'Masukkan garam, merica, kaldu bubuk, dan minyak wijen. Aduk rata.',
                'Taburi dengan daun bawang iris, angkat, dan sajikan selagi panas.'
            ],
            'estimated_cost' => 10000,
            'cooking_time' => 10,
            'cooking_tool' => 'Kompor Gas',
            'nutritional_info' => [
                'calories' => '180 kkal',
                'protein' => '10g',
                'carbs' => '8g',
                'fat' => '12g'
            ],
            'is_ai_generated' => false,
            'user_id' => $user->user_id
        ]);

        Recipe::create([
            'title' => 'Orek Tempe Manis Gurih',
            'description' => 'Lauk hemat andalan tahan lama. Rasanya manis, gurih, dan bisa disimpan untuk lauk makan besok hari.',
            'ingredients' => [
                '1 papan tempe ukuran sedang, potong dadu kecil',
                '3 siung bawang merah, iris tipis',
                '2 siung bawang putih, cincang halus',
                '2 buah cabai merah keriting, iris serong',
                '3 sdm kecap manis',
                '1 lembar daun salam (opsional)',
                'Garam dan kaldu bubuk secukupnya',
                'Minyak goreng secukupnya untuk menggoreng tempe'
            ],
            'steps' => [
                'Goreng potongan tempe dalam minyak panas hingga setengah kering atau matang kecokelatan. Angkat dan tiriskan.',
                'Kurangi minyak di wajan, sisakan sekitar 2 sdm. Tumis bawang merah, bawang putih, cabai, dan daun salam hingga layu dan wangi.',
                'Masukkan tempe yang sudah digoreng tadi. Aduk rata.',
                'Tambahkan kecap manis, garam, kaldu bubuk, dan sedikit air (sekitar 3 sdm) agar bumbu meresap.',
                'Masak dengan api kecil hingga air menyusut dan kecap meresap ke dalam tempe. Aduk rata agar tidak gosong.',
                'Orek tempe manis gurih siap disandingkan dengan nasi hangat.'
            ],
            'estimated_cost' => 7000,
            'cooking_time' => 12,
            'cooking_tool' => 'Wajan',
            'nutritional_info' => [
                'calories' => '290 kkal',
                'protein' => '16g',
                'carbs' => '22g',
                'fat' => '15g'
            ],
            'is_ai_generated' => false,
            'user_id' => $user->user_id
        ]);
    }
}
