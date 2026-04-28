<?php

namespace App\Http\Controllers;

class ProfileController extends Controller
{
    public function get()
    {
        return [
            "name" => "John Doe",
            "age" => 25,
        ];
    }

    public function stats()
    {
        return [
            "posts_count"=> 10,
            "comments_count"=> 10,
        ];
    }
}
