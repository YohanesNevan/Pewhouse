<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount(['animals' => function ($query): void {
            $query->where('status', 'available');
        }])->get();

        $animals = Animal::with('category')
            ->withCount(['adoptionApplications as pending_applications_count' => function ($query): void {
                $query->where('status', 'pending');
            }])
            ->where('status', 'available')
            ->latest()
            ->take(6)
            ->get();

        return view('public.home', compact('categories', 'animals'));
    }

    public function animals(Request $request): View
    {
        $categories = Category::withCount(['animals' => function ($query): void {
            $query->where('status', 'available');
        }])->get();

        $search = trim($request->input('q', ''));
        $selectedCategory = $request->input('category');
        $selectedStatus = $request->input('status', '');

        if (! in_array($selectedStatus, ['available', 'reserved', 'adopted'], true)) {
            $selectedStatus = '';
        }

        $query = Animal::with('category')
            ->withCount(['adoptionApplications as pending_applications_count' => function ($q): void {
                $q->where('status', 'pending');
            }]);

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }

        if ($selectedStatus !== '') {
            $query->where('status', $selectedStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('species', 'like', '%'.$search.'%');
            });
        }

        $animals = $query->latest()->paginate(9)->withQueryString();

        return view('public.animals.index', compact(
            'categories',
            'animals',
            'search',
            'selectedCategory',
            'selectedStatus'
        ));
    }

    public function showAnimal(Animal $animal): View
    {
        $animal->load('category');

        $pendingApplicantsCount = AdoptionApplication::where('animal_id', $animal->id)
            ->where('status', 'pending')
            ->count();

        $existingApplication = null;
        if (auth()->check() && auth()->user()->role === 'adopter') {
            $existingApplication = AdoptionApplication::where('user_id', auth()->id())
                ->where('animal_id', $animal->id)
                ->whereIn('status', ['pending', 'approved', 'completed'])
                ->latest()
                ->first();
        }

        return view('public.animals.show', compact(
            'animal',
            'pendingApplicantsCount',
            'existingApplication'
        ));
    }

    public function about(): View
    {
        $totalAnimals = Animal::count();
        $adoptedAnimals = Animal::where('status', 'adopted')->count();
        $totalCategories = Category::count();

        return view('public.about', compact('totalAnimals', 'adoptedAnimals', 'totalCategories'));
    }
}
