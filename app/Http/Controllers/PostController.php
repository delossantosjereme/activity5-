<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;


class PostController extends Controller
{
    public $school = "Mindoro State University";

    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Post::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $post = Post::create([
            'message' => trim($validated['message']),
        ]);

        return response()->json([
            'success' => true,
            'data' => $post,
        ], 201);
    }

    public function read()
    {
        $message = "Hello, I am a student of $this->school";

        return response()->json([
            'message' => $message,
        ]);
    }

    public function greet($name)
    {
        $message = "Hello, $name! Welcome to $this->school";

        return response()->json([
           'name' => $name,
           'message' => $message,
        ]);
    }
}
