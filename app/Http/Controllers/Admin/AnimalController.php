<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    public function index()
    {
        $animals = Animal::with('category')->latest()->paginate(10);
        return view('admin.animals.index', compact('animals'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.animals.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'species'     => 'required|string|max:255',
            'age'         => 'required|string|max:100',
            'gender'      => 'required|in:male,female, unknown',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'required|in:available,reserved,adopted',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('animals', 'public');
        }

        Animal::create($validated);

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Animal $animal)
    {
        $categories = Category::all();
        return view('admin.animals.edit', compact('animal', 'categories'));
    }

    public function update(Request $request, Animal $animal)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'species'     => 'required|string|max:255',
            'age'         => 'required|string|max:100',
            'gender'      => 'required|in:male,female, unknown',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'required|in:available,reserved,adopted',
        ]);

        if ($request->hasFile('image')) {
            if ($animal->image && Storage::disk('public')->exists($animal->image)) {
                Storage::disk('public')->delete($animal->image);
            }
            $validated['image'] = $request->file('image')->store('animals', 'public');
        }

        $animal->update($validated);

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Animal $animal)
    {
        if ($animal->image && Storage::disk('public')->exists($animal->image)) {
            Storage::disk('public')->delete($animal->image);
        }

        $animal->delete();

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data hewan berhasil dihapus.');
    }
}