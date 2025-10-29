<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use App\Models\ServiceTag;

class ServiceCategoryTagSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Pakej Terapi Badan' => [
                'description' => 'Serlahkan aura kewanitaan anda dengan pakej spa esklusif Lunara Spa . Hilangkan toksin dari badan, bersihkan kulit dan kembalikan kecantikan dalaman anda dengan pakej spa menyeluruh.',
                'tags' => ['Wanita Aktif', 'Golongan Berumur', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc1.png',
            ],
            'Terapi Urutan' => [
                'description' => 'Bawa minda dan badan anda ke dalam suasana ketenangan serta aktifkan proses penyembuhan pada masa yang sama. Kesejahteraan umum anda terjamin dalam jagaan kami.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc2.png',
            ],
            'Skrub' => [
                'description' => 'Rutin kecantikan Mesir sejak zaman dulu lagi untuk membuang sel-sel kulit mati dan kotoran daripada lapisan kulit anda. Skrub membantu memberi lapisan kelembapan kulit dan lapisan minyak badan baharu dan bersih.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc4.png',
            ],
            'Rawatan Muka' => [
                'description' => 'Tampak lebih segar dan bertenaga. Pilih pakej rawatan wajah yang bersesuain untuk membantu anda menyelesaikan masalah kulit muka.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc5.png',
            ],
            'Terapi Rendaman' => [
                'description' => 'Tenangkan otot anda, bersihkan kulit dan tenangkan minda anda dengan pakej-pakej mandian Lunara Spa.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc6.png',
            ],
            'Terapi Wap' => [
                'description' => 'Tarik nafas secara perlahan dan rehatkan otot anda, dari kepala hingga ke kaki di sauna Lunara Spa. Sauna juga sememangnya terbukti dalam membantu proses pengurangan berat badan anda.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc7.png',
            ],
            'Terapi Kaki' => [
                'description' => 'Lepaskan segala ketegangan anda dengan urutan kaki yang melegakan dan selesa. Bayangkan perasaan yang memuaskan dan lega selepas kami lepaskan titik-titik sakit di kaki anda. Itulah jaminan Lunara Spa.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc8.png',
            ],
            'Terapi Wax' => [
                'description' => 'Dapatkan kulit yang lebih halus dan lembut, pertumbuhan bulu yang lebih nipis dan lebih halus, serta tiada lagi pertumbuhan bulu di tempat yang tidak diingini.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc9.png',
            ],
            'Terapi Bekam' => [
                'description' => 'Amalan yang diamalkan oleh Rasullulah S.A.W. sebagai kaedah perubatan dan pengubatan penyakit.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc10.png',
            ],
            'Terapi Sinus' => [
                'description' => 'Masalah resdung membuatkan anda berasa tidak selesa dan hilang mood. Jangan risau, anda akan lega setelah kami selesaikan semuanya untuk anda!',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc11.png',
            ],
            'Terapi Balutan' => [
                'description' => 'Hilangkan toksin dari badan, baiki kontur badan anda buat sementara waktu, buang kulit mati, pelembapan intensif dan relaksasi anda dengan pakej balutan badan menyeluruh.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc12.png',
            ],
            'Terapi Pemulihan' => [
                'description' => 'Redakan kesakitan dan dapatkan kembali fleksibiliti anda untuk meluangkan masa yang lebih berkualiti bersama orang tersayang.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc13.png',
            ],
            'Lain-lain' => [
                'description' => 'Walaupun nampak kecil, namun impaknya besar. Pilih pakej – pakej eyelash perming dan manikur/pedikur untuk kuku anda.',
                'tags' => ['Bakal Pengantin', 'Suri Rumah', 'Ibu Lepas Bersalin', 'Wanita Bekerjaya'],
                'image' => 'service-category/sc14.png'
            ],
        ];

        foreach ($categories as $categoryName => $data) {
            // Create category
            $category = ServiceCategory::create(['name' => $categoryName]);

            // Set category description
            $category->description = $data['description'];
            $category->image = $data['image'];
            $category->save();

            // Create tags and attach them to the category
            foreach ($data['tags'] as $tagName) {
                $tag = ServiceTag::firstOrCreate(['name' => $tagName]);
                $category->tags()->attach($tag);
            }
        }
    }
}
