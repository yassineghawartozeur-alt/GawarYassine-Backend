<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('back.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('back.testimonial.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:testimonials,name'],
            'job' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:100'],
            'image' => ['required', 'file', 'mimes:jpeg,png,svg', 'max:1024'],
        ], [
            'name.required' => 'Le champ nom est obligatoire.',
            'name.unique' => 'Ce nom existe déjà dans les témoignages.',
            'job.required' => 'Le champ poste / métier est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'description.max' => 'La description ne doit pas dépasser 100 caractères.',
            'image.required' => "L'image est obligatoire lors de la création.",
            'image.mimes' => "L'image doit être au format jpeg, png ou svg.",
            'image.max' => "La taille de l'image ne doit pas dépasser 1 Mo.",
        ]);

        $validated['image'] = $request->file('image')->store('testimonials', 'public');

        Testimonial::create($validated);

        return redirect()->route('back.testimonials.index')->with('success', 'Le témoignage a été ajouté avec succès.');
    }

    public function show(Testimonial $testimonial)
    {
        return view('back.testimonial.show', compact('testimonial'));
    }

    public function edit(Testimonial $testimonial)
    {
        return view('back.testimonial.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('testimonials', 'name')->ignore($testimonial->id)],
            'job' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'file', 'mimes:jpeg,png,svg', 'max:1024'],
        ], [
            'name.required' => 'Le champ nom est obligatoire.',
            'name.unique' => 'Ce nom existe déjà dans les témoignages.',
            'job.required' => 'Le champ poste / métier est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'description.max' => 'La description ne doit pas dépasser 100 caractères.',
            'image.mimes' => "L'image doit être au format jpeg, png ou svg.",
            'image.max' => "La taille de l'image ne doit pas dépasser 1 Mo.",
        ]);

        if ($request->hasFile('image')) {
            if ($testimonial->image && Storage::disk('public')->exists($testimonial->image)) {
                Storage::disk('public')->delete($testimonial->image);
            }
            $validated['image'] = $request->file('image')->store('testimonials', 'public');
        } else {
            unset($validated['image']);
        }

        $testimonial->update($validated);

        return redirect()->route('back.testimonials.index')->with('success', 'Le témoignage a été modifié avec succès.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->image && Storage::disk('public')->exists($testimonial->image)) {
            Storage::disk('public')->delete($testimonial->image);
        }

        $testimonial->delete();

        return redirect()->route('back.testimonials.index')->with('success', 'Le témoignage a été supprimé avec succès.');
    }
}