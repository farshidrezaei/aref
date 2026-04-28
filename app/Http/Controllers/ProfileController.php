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
}
