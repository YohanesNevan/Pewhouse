<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\Category;
use App\Models\User;

function createAdopterUser(): User
{
    return User::factory()->create()->refresh();
}

function createAdminUser(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin->refresh();
}

function createAnimalForAdoption(string $status = 'available', string $name = 'Mochi'): Animal
{
    $category = Category::firstOrCreate(
        ['name' => 'Kucing'],
        ['description' => 'Kategori kucing'],
    );

    return Animal::create([
        'category_id' => $category->id,
        'name' => $name,
        'species' => 'Persia',
        'age' => 2,
        'gender' => 'female',
        'description' => 'Sehat, aktif, dan sudah divaksin.',
        'status' => $status,
    ]);
}

test('guests are redirected to login when accessing adopter dashboard or adoption pages', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('adopter.adoptions.index'))->assertRedirect(route('login'));
    $this->get(route('adopter.adoptions.create'))->assertRedirect(route('login'));
});

test('adopter sees adopter dashboard with stats and available animals after login', function () {
    $adopter = createAdopterUser();
    $animal = createAnimalForAdoption('available', 'Luna');

    $response = $this->actingAs($adopter)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('Dashboard Adopter')
        ->assertSee($animal->name)
        ->assertSee('Ajukan Adopsi');
});

test('admin visiting user dashboard is redirected to admin dashboard and blocked from adopter routes', function () {
    $admin = createAdminUser();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertRedirect(route('admin.dashboard'));

    $this->actingAs($admin)
        ->get(route('adopter.adoptions.index'))
        ->assertForbidden();
});

test('adopter can create, view, update, and cancel their pending adoption application', function () {
    $adopter = createAdopterUser();
    $firstAnimal = createAnimalForAdoption('available', 'Mochi');
    $secondAnimal = createAnimalForAdoption('available', 'Milo');

    // Create form with preselected animal
    $this->actingAs($adopter)
        ->get(route('adopter.adoptions.create', ['animal_id' => $firstAnimal->id]))
        ->assertOk()
        ->assertSee('Form Pengajuan Adopsi')
        ->assertSee($firstAnimal->name);

    // Store
    $storeResponse = $this->actingAs($adopter)
        ->post(route('adopter.adoptions.store'), [
            'animal_id' => $firstAnimal->id,
            'phone' => '081234567890',
            'address' => 'Jl. Kaliurang KM 7, Sleman, Yogyakarta',
            'reason_for_adoption' => 'Saya sudah berpengalaman merawat kucing dan memiliki halaman tertutup.',
        ]);

    $application = AdoptionApplication::whereBelongsTo($adopter)->firstOrFail();

    $storeResponse
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('adopter.adoptions.thanks', $application));

    $this->actingAs($adopter)
        ->get(route('adopter.adoptions.thanks', $application))
        ->assertOk()
        ->assertSee('Salurkan Donasi Sukarela');

    expect($application->status)->toBe('pending')
        ->and($application->animal_id)->toBe($firstAnimal->id);

    // Index & filter
    $this->actingAs($adopter)
        ->get(route('adopter.adoptions.index', ['status' => 'pending']))
        ->assertOk()
        ->assertSee($firstAnimal->name)
        ->assertSee('081234567890');

    // Show
    $this->actingAs($adopter)
        ->get(route('adopter.adoptions.show', $application))
        ->assertOk()
        ->assertSee($firstAnimal->name)
        ->assertSee('Jl. Kaliurang KM 7, Sleman, Yogyakarta');

    // Edit form
    $this->actingAs($adopter)
        ->get(route('adopter.adoptions.edit', $application))
        ->assertOk()
        ->assertSee('Edit Pengajuan Adopsi');

    // Update
    $this->actingAs($adopter)
        ->put(route('adopter.adoptions.update', $application), [
            'animal_id' => $secondAnimal->id,
            'phone' => '089876543210',
            'address' => 'Jl. Gejayan No. 15, Yogyakarta',
            'reason_for_adoption' => 'Alamat sudah diperbarui dan siap menjemput minggu ini.',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('adopter.adoptions.show', $application));

    $application->refresh();
    expect($application->animal_id)->toBe($secondAnimal->id)
        ->and($application->phone)->toBe('089876543210');

    // Delete (cancel)
    $this->actingAs($adopter)
        ->delete(route('adopter.adoptions.destroy', $application))
        ->assertRedirect(route('adopter.adoptions.index'));

    $this->assertDatabaseMissing('adoption_applications', [
        'id' => $application->id,
    ]);
});

test('adopter cannot submit application for unavailable animal or duplicate pending application', function () {
    $adopter = createAdopterUser();
    $adoptedAnimal = createAnimalForAdoption('adopted', 'Bruno');
    $availableAnimal = createAnimalForAdoption('available', 'Kiwi');

    $this->actingAs($adopter)
        ->post(route('adopter.adoptions.store'), [
            'animal_id' => $adoptedAnimal->id,
            'phone' => '081234567890',
            'address' => 'Jl. Malioboro No. 1',
            'reason_for_adoption' => 'Ingin merawat dengan baik di rumah.',
        ])
        ->assertSessionHasErrors('animal_id');

    AdoptionApplication::create([
        'user_id' => $adopter->id,
        'animal_id' => $availableAnimal->id,
        'phone' => '081234567890',
        'address' => 'Jl. Malioboro No. 1',
        'reason_for_adoption' => 'Pengajuan pertama yang masih menunggu.',
        'status' => 'pending',
    ]);

    $this->actingAs($adopter)
        ->post(route('adopter.adoptions.store'), [
            'animal_id' => $availableAnimal->id,
            'phone' => '081234567890',
            'address' => 'Jl. Malioboro No. 1',
            'reason_for_adoption' => 'Pengajuan kedua untuk hewan yang sama.',
        ])
        ->assertSessionHasErrors('animal_id');
});

test('adopter cannot access another adopter application or modify reviewed application', function () {
    $owner = createAdopterUser();
    $otherAdopter = createAdopterUser();
    $animal = createAnimalForAdoption('available', 'Nemo');

    $pendingApp = AdoptionApplication::create([
        'user_id' => $owner->id,
        'animal_id' => $animal->id,
        'phone' => '081111111111',
        'address' => 'Jl. Solo No. 10',
        'reason_for_adoption' => 'Siap merawat sepenuh hati.',
        'status' => 'pending',
    ]);

    // Other adopter cannot view, edit, update, or delete
    $this->actingAs($otherAdopter)->get(route('adopter.adoptions.show', $pendingApp))->assertForbidden();
    $this->actingAs($otherAdopter)->get(route('adopter.adoptions.edit', $pendingApp))->assertForbidden();
    $this->actingAs($otherAdopter)->put(route('adopter.adoptions.update', $pendingApp), [
        'animal_id' => $animal->id,
        'phone' => '082222222222',
        'address' => 'Alamat lain',
        'reason_for_adoption' => 'Mencoba ubah pengajuan orang lain.',
    ])->assertForbidden();
    $this->actingAs($otherAdopter)->delete(route('adopter.adoptions.destroy', $pendingApp))->assertForbidden();

    // Owner cannot edit, update, or delete once approved
    $pendingApp->update([
        'status' => 'approved',
        'admin_notes' => 'Disetujui, silakan datang hari Sabtu.',
        'reviewed_at' => now()->toDateString(),
    ]);

    $this->actingAs($owner)->get(route('adopter.adoptions.show', $pendingApp))
        ->assertOk()
        ->assertSee('Disetujui, silakan datang hari Sabtu.');
    $this->actingAs($owner)->get(route('adopter.adoptions.edit', $pendingApp))->assertForbidden();
    $this->actingAs($owner)->put(route('adopter.adoptions.update', $pendingApp), [
        'animal_id' => $animal->id,
        'phone' => '083333333333',
        'address' => 'Alamat baru',
        'reason_for_adoption' => 'Mencoba mengubah setelah disetujui.',
    ])->assertForbidden();
    $this->actingAs($owner)->delete(route('adopter.adoptions.destroy', $pendingApp))->assertForbidden();
});
