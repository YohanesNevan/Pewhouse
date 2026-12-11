<?php

use App\Models\Animal;
use App\Models\Category;
use App\Models\User;

function createCategoryAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin->refresh();
}

function createCategoryAdopter(): User
{
    return User::factory()->create()->refresh();
}

test('admin can list, create, update, and delete empty categories', function () {
    $admin = createCategoryAdmin();

    // Index & Create view
    $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.categories.create'))->assertOk();

    // Store
    $this->actingAs($admin)
        ->post(route('admin.categories.store'), [
            'name' => 'Kelinci',
            'description' => 'Kategori untuk hewan peliharaan kelinci.',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.categories.index'));

    $category = Category::where('name', 'Kelinci')->firstOrFail();

    // Duplicate name validation
    $this->actingAs($admin)
        ->post(route('admin.categories.store'), [
            'name' => 'Kelinci',
            'description' => 'Duplikat',
        ])
        ->assertSessionHasErrors('name');

    // Edit view & Update
    $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk();

    $this->actingAs($admin)
        ->put(route('admin.categories.update', $category), [
            'name' => 'Kelinci Hias',
            'description' => 'Kategori kelinci peliharaan.',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.categories.index'));

    expect($category->fresh()->name)->toBe('Kelinci Hias');

    // Delete empty category
    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

test('admin cannot delete a category that still has animals', function () {
    $admin = createCategoryAdmin();

    $category = Category::create([
        'name' => 'Kucing',
        'description' => 'Kategori kucing',
    ]);

    Animal::create([
        'category_id' => $category->id,
        'name' => 'Mochi',
        'species' => 'Persia',
        'age' => 2,
        'gender' => 'female',
        'description' => 'Kucing sehat.',
        'status' => 'available',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('categories', ['id' => $category->id]);
});

test('guests and adopters cannot access admin category management', function () {
    $adopter = createCategoryAdopter();

    $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
    $this->actingAs($adopter)->get(route('admin.categories.index'))->assertForbidden();
    $this->actingAs($adopter)->post(route('admin.categories.store'), [
        'name' => 'Hamster',
    ])->assertForbidden();
});
