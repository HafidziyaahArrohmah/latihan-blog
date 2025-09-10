<?php

namespace App\Models;


class Post
{
    static $blog_posts = [
        [
            "title" => "Judul Post Pertama",
            "slug" => "judul-post-pertama",
            "author" => "Hafidziyah",
            "body" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis vero blanditiis consequuntur magnam, eligendi est odio optio beatae impedit inventore quae, eos voluptas? Incidunt debitis, adipisci molestias sapiente consequatur, nostrum tenetur tempore voluptas quaerat veniam perferendis sequi alias, soluta earum labore rem! Adipisci, impedit totam accusamus iste illum at quasi ipsum rerum architecto deleniti aspernatur laborum quibusdam deserunt, provident explicabo maiores vero doloribus reiciendis? Consequatur laborum dignissimos error voluptatum fuga vitae laudantium! Reprehenderit molestias repellendus accusantium autem assumenda dicta delectus consequuntur quaerat, doloribus nesciunt officia aspernatur quibusdam numquam corrupti, mollitia ipsam praesentium. Voluptates aperiam ipsa nihil nemo tenetur dolorem quaerat."
        ],
        [
            "title" => "Judul Post Kedua",
            "slug" => "judul-post-kedua",
            "author" => "Arrohmah",
            "body" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Porro fugiat, omnis at inventore voluptate molestias, dolores eveniet quod dicta odit ipsa ullam. Minima at voluptates alias, hic eos eum quos quidem explicabo! Reprehenderit aliquid at praesentium dicta minus sit mollitia incidunt natus voluptatibus officiis quod blanditiis assumenda, itaque dolorum suscipit iusto, a inventore quia labore est. Quisquam, voluptatem deleniti. Doloremque, inventore nisi consectetur harum molestias, earum ullam beatae blanditiis cum quo at eum rerum delectus officia omnis quae. Error iste quam voluptas quae ipsa illum dicta corporis culpa. Est cum dolorem amet commodi corrupti, aut minima unde dolorum neque maiores quibusdam placeat officia consequuntur exercitationem necessitatibus et voluptates pariatur, asperiores in debitis natus eveniet voluptas! Illum, recusandae! Voluptate, accusamus harum."
        ],
    ];


    public static function all()
    {
        return collect(self::$blog_posts);
    }

    public static function find($slug)
    {
        $posts = static::all();
        return $posts->firstWhere('slug', $slug);
    }
}
