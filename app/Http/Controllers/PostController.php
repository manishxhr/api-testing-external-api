<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PostController extends Controller
{
    public function show(){
       $response= Http::get('https://jsonplaceholder.typicode.com/users');
       $posts = $response->json();
    //    dd($posts);
    return view('welcome',compact('posts'));
    }
}
