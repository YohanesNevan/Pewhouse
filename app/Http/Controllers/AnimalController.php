<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnimalController extends Controller
{
    public function index(): View
    {
        $animals = Animal::with('category')->latest()->paginate(10);

        return view('admin.animals.index', compact('animals'));
    }

    public function create(): View
    {
        $categories = Category::all();

        return view('admin.animals.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'gender' => 'required|in:male,female,unknown',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:available,reserved,adopted',
        ], [
            'category_id.required' => 'Kategori hewan wajib dipilih.',
            'name.required' => 'Nama hewan wajib diisi.',
            'species.required' => 'Jenis/ras hewan wajib diisi.',
            'age.required' => 'Umur hewan wajib diisi.',
            'age.integer' => 'Umur hewan harus berupa angka.',
            'description.required' => 'Deskripsi hewan wajib diisi.',
            'image.image' => 'File foto harus berupa gambar.',
            'image.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $pathFoto = null;
        if ($request->hasFile('image')) {
            $pathFoto = $request->file('image')->store('animals', 'public');
        }

        Animal::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'species' => $request->species,
            'age' => $request->age,
            'gender' => $request->gender,
            'description' => $request->description,
            'image' => $pathFoto,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Animal $animal): View
    {
        $categories = Category::all();

        return view('admin.animals.edit', compact('animal', 'categories'));
    }

    public function update(Request $request, Animal $animal): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'gender' => 'required|in:male,female,unknown',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:available,reserved,adopted',
        ], [
            'category_id.required' => 'Kategori hewan wajib dipilih.',
            'name.required' => 'Nama hewan wajib diisi.',
            'species.required' => 'Jenis/ras hewan wajib diisi.',
            'age.required' => 'Umur hewan wajib diisi.',
            'age.integer' => 'Umur hewan harus berupa angka.',
            'description.required' => 'Deskripsi hewan wajib diisi.',
        ]);

        $pathFoto = $animal->image;
        if ($request->hasFile('image')) {
            if ($animal->image && Storage::disk('public')->exists($animal->image)) {
                Storage::disk('public')->delete($animal->image);
            }
            $pathFoto = $request->file('image')->store('animals', 'public');
        }

        $animal->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'species' => $request->species,
            'age' => $request->age,
            'gender' => $request->gender,
            'description' => $request->description,
            'image' => $pathFoto,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Animal $animal): RedirectResponse
    {
        if ($animal->image && Storage::disk('public')->exists($animal->image)) {
            Storage::disk('public')->delete($animal->image);
        }

        $animal->delete();

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data hewan berhasil dihapus.');
    }
}
