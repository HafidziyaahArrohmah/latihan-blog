<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Post;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => 'Hafidziyah Arrohmah',
            'username' => 'arrohmah',
            'email' => 'fifi@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        // User::create([
        //     'name' => 'Keisya Hanifa',
        //     'email' => 'hanifa@gmail.com',
        //     'password' => bcrypt('54321')
        // ]);

        User::factory(3)->create();

        Category::create([
            'name' => 'Web Programming',
            'slug' => 'web-programming'
        ]);

         Category::create([
            'name' => 'Web Design',
            'slug' => 'web-design'
        ]);

        Category::create([
            'name' => 'Personal',
            'slug' => 'personal'
        ]);

        Post::factory(20)->create();

        // Post::create([
        //     'title' => 'Judul Pertama',
        //     'slug' => 'judul-pertama',
        //     'excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in.',
        //     'body' => '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in. Veniam porro consectetur laborum illo magnam commodi assumenda consequuntur quos animi mollitia aspernatur vitae, voluptas est praesentium qui sed illum aperiam repudiandae, soluta sequi!</p> <p>Impedit aliquid harum eius ipsam, minus consectetur odit tenetur hic non voluptates odio. Officia dolores praesentium distinctio porro esse, qui, cupiditate maxime quae non cumque et enim obcaecati facilis excepturi?</p> <p>Saepe mollitia error ut eligendi quod quo, ipsam perferendis, possimus enim delectus dolore vero libero recusandae ipsum, laudantium illo itaque aut adipisci dolor! Ea hic nisi, tempore expedita nemo blanditiis eligendi. Saepe amet animi at veniam earum vitae magni soluta obcaecati repudiandae ipsum?</p>',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Ke Dua',
        //     'slug' => 'judul-ke-dua',
        //     'excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in.',
        //     'body' => '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in. Veniam porro consectetur laborum illo magnam commodi assumenda consequuntur quos animi mollitia aspernatur vitae, voluptas est praesentium qui sed illum aperiam repudiandae, soluta sequi!</p> <p>Impedit aliquid harum eius ipsam, minus consectetur odit tenetur hic non voluptates odio. Officia dolores praesentium distinctio porro esse, qui, cupiditate maxime quae non cumque et enim obcaecati facilis excepturi?</p> <p>Saepe mollitia error ut eligendi quod quo, ipsam perferendis, possimus enim delectus dolore vero libero recusandae ipsum, laudantium illo itaque aut adipisci dolor! Ea hic nisi, tempore expedita nemo blanditiis eligendi. Saepe amet animi at veniam earum vitae magni soluta obcaecati repudiandae ipsum?</p>',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Ke Tiga',
        //     'slug' => 'judul-ke-tiga',
        //     'excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in.',
        //     'body' => '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in. Veniam porro consectetur laborum illo magnam commodi assumenda consequuntur quos animi mollitia aspernatur vitae, voluptas est praesentium qui sed illum aperiam repudiandae, soluta sequi!</p> <p>Impedit aliquid harum eius ipsam, minus consectetur odit tenetur hic non voluptates odio. Officia dolores praesentium distinctio porro esse, qui, cupiditate maxime quae non cumque et enim obcaecati facilis excepturi?</p> <p>Saepe mollitia error ut eligendi quod quo, ipsam perferendis, possimus enim delectus dolore vero libero recusandae ipsum, laudantium illo itaque aut adipisci dolor! Ea hic nisi, tempore expedita nemo blanditiis eligendi. Saepe amet animi at veniam earum vitae magni soluta obcaecati repudiandae ipsum?</p>',
        //     'category_id' => 2,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Ke Empat',
        //     'slug' => 'judul-ke-empat',
        //     'excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in.',
        //     'body' => '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laboriosam ut, magni asperiores reprehenderit sequi quasi, consequuntur, voluptate ullam ipsa cumque sed! Sunt, in. Veniam porro consectetur laborum illo magnam commodi assumenda consequuntur quos animi mollitia aspernatur vitae, voluptas est praesentium qui sed illum aperiam repudiandae, soluta sequi!</p> <p>Impedit aliquid harum eius ipsam, minus consectetur odit tenetur hic non voluptates odio. Officia dolores praesentium distinctio porro esse, qui, cupiditate maxime quae non cumque et enim obcaecati facilis excepturi?</p> <p>Saepe mollitia error ut eligendi quod quo, ipsam perferendis, possimus enim delectus dolore vero libero recusandae ipsum, laudantium illo itaque aut adipisci dolor! Ea hic nisi, tempore expedita nemo blanditiis eligendi. Saepe amet animi at veniam earum vitae magni soluta obcaecati repudiandae ipsum?</p>',
        //     'category_id' => 2,
        //     'user_id' => 2
        // ]);
    }
}
