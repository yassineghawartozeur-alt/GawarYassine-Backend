<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('back.post.index', compact('posts'));
    }

    public function create()
    {
        return view('back.post.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'image' => ['required', 'image', 'mimes:jpeg,png', 'max:2048'],
        ], [
            'title.required' => 'Le champ titre est obligatoire.',
            'author.required' => "Le champ auteur est obligatoire.",
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'image.required' => "L'image est obligatoire lors de la création.",
            'image.image' => "Le fichier sélectionné doit être une image.",
            'image.mimes' => "L'image doit être au format jpeg ou png.",
            'image.max' => "La taille de l'image ne doit pas dépasser 2 Mo.",
        ]);

        $validated['image'] = $request->file('image')->store('posts', 'public');

        Post::create($validated);

        return redirect()->route('back.posts.index')->with('success', "L'article a été créé avec succès.");
    }

    public function show(Post $post)
    {
        return view('back.post.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('back.post.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png', 'max:2048'],
        ], [
            'title.required' => 'Le champ titre est obligatoire.',
            'author.required' => "Le champ auteur est obligatoire.",
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'image.image' => "Le fichier sélectionné doit être une image.",
            'image.mimes' => "L'image doit être au format jpeg ou png.",
            'image.max' => "La taille de l'image ne doit pas dépasser 2 Mo.",
        ]);

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        } else {
            unset($validated['image']);
        }

        $post->update($validated);

        return redirect()->route('back.posts.index')->with('success', "L'article a été modifié avec succès.");
    }

    public function destroy(Post $post)
    {
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('back.posts.index')->with('success', "L'article a été supprimé avec succès.");
    }
}