<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\Category;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function makeAdopter(): User
{
    return User::factory()->create()->refresh();
}

function makeAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin->refresh();
}

function makeAnimal(string $status = 'available', string $name = 'Mochi'): Animal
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

test('multi-applicant screening approves one applicant, reserves animal, auto-rejects others, and completes handover', function () {
    $admin = makeAdmin();
    $adopterOne = makeAdopter();
    $adopterTwo = makeAdopter();
    $adopterThree = makeAdopter();
    $animal = makeAnimal('available', 'Mochi');

    // Two adopters apply for the same available animal
    $this->actingAs($adopterOne)->post(route('adopter.adoptions.store'), [
        'animal_id' => $animal->id,
        'phone' => '081111111111',
        'address' => 'Jl. Kaliurang KM 5, Yogyakarta',
        'reason_for_adoption' => 'Rumah luas dan sudah terbiasa merawat kucing.',
    ])->assertSessionHasNoErrors();

    $this->actingAs($adopterTwo)->post(route('adopter.adoptions.store'), [
        'animal_id' => $animal->id,
        'phone' => '082222222222',
        'address' => 'Jl. Magelang KM 4, Yogyakarta',
        'reason_for_adoption' => 'Ingin memberikan rumah yang nyaman untuk Mochi.',
    ])->assertSessionHasNoErrors();

    // Animal remains available while both applications are pending
    expect($animal->fresh()->status)->toBe('available');

    // Public catalog and home cards display live pending applicant count
    $this->get(route('home'))->assertOk()->assertSee('2 pelamar');
    $this->get(route('public.animals.index'))->assertOk()->assertSee('2 pelamar');

    $appOne = AdoptionApplication::whereBelongsTo($adopterOne)->firstOrFail();
    $appTwo = AdoptionApplication::whereBelongsTo($adopterTwo)->firstOrFail();

    // Admin views screening detail (must show other pending applicants warning)
    $this->actingAs($admin)
        ->get(route('admin.adoptions.show', $appOne))
        ->assertOk()
        ->assertSee('Multi-Applicant Screening')
        ->assertSee($adopterOne->name);

    // Admin approves applicant 1
    $this->actingAs($admin)
        ->patch(route('admin.adoptions.approve', $appOne), [
            'admin_notes' => 'Silakan datang Sabtu pukul 10.00 WIB.',
        ])
        ->assertRedirect(route('admin.adoptions.show', $appOne));

    $appOne->refresh();
    $appTwo->refresh();
    $animal->refresh();

    expect($appOne->status)->toBe('approved')
        ->and($appOne->reviewed_at)->not->toBeNull()
        ->and($appOne->admin_notes)->toBe('Silakan datang Sabtu pukul 10.00 WIB.')
        ->and($animal->status)->toBe('reserved')
        ->and($appTwo->status)->toBe('rejected')
        ->and($appTwo->reviewed_at)->not->toBeNull()
        ->and($appTwo->admin_notes)->toContain('calon adopter lain');

    // Third adopter cannot apply while animal is reserved
    $this->actingAs($adopterThree)->post(route('adopter.adoptions.store'), [
        'animal_id' => $animal->id,
        'phone' => '083333333333',
        'address' => 'Jl. Gejayan No. 12',
        'reason_for_adoption' => 'Mencoba melamar hewan yang sudah reserved.',
    ])->assertSessionHasErrors('animal_id');

    // Public detail page reflects reserved status
    $this->get(route('public.animals.show', $animal))
        ->assertOk()
        ->assertSee('Sedang Dipesan (Reserved)');

    // Admin completes physical handover
    $this->actingAs($admin)
        ->patch(route('admin.adoptions.complete', $appOne))
        ->assertRedirect(route('admin.adoptions.show', $appOne));

    expect($appOne->fresh()->status)->toBe('completed')
        ->and($animal->fresh()->status)->toBe('adopted');

    // Public detail page reflects adopted status
    $this->get(route('public.animals.show', $animal))
        ->assertOk()
        ->assertSee('Telah Menemukan Rumah Baru');
});

test('admin manual rejection keeps animal available', function () {
    $admin = makeAdmin();
    $adopter = makeAdopter();
    $animal = makeAnimal('available', 'Luna');

    $application = AdoptionApplication::create([
        'user_id' => $adopter->id,
        'animal_id' => $animal->id,
        'phone' => '081234567890',
        'address' => 'Jl. Parangtritis No. 8',
        'reason_for_adoption' => 'Ingin mengadopsi kucing untuk teman di rumah.',
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.adoptions.reject', $application), [
            'admin_notes' => 'Lingkungan kos tidak mengizinkan hewan peliharaan.',
        ])
        ->assertRedirect(route('admin.adoptions.show', $application));

    expect($application->fresh()->status)->toBe('rejected')
        ->and($application->fresh()->reviewed_at)->not->toBeNull()
        ->and($animal->fresh()->status)->toBe('available');
});

function fakePngUpload(string $filename): UploadedFile
{
    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

    return UploadedFile::fake()->createWithContent($filename, $tinyPng);
}

test('guest and adopter can submit manual donations with proof and admin verifies totals accurately', function () {
    Storage::fake('public');

    $admin = makeAdmin();
    $adopter = makeAdopter();
    $animal = makeAnimal('available', 'Milo');

    // 1. Guest submits donation without login
    $guestProof = fakePngUpload('bukti-guest.png');

    $this->post(route('public.donations.store'), [
        'donor_name' => 'Budi Santoso',
        'donor_email' => 'budi@example.com',
        'amount' => 100000,
        'payment_method' => 'bank_transfer',
        'proof_of_payment' => $guestProof,
        'notes' => 'Untuk pakan anjing penampungan.',
    ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('public.donations.index'));

    $guestDonation = Donation::where('donor_name', 'Budi Santoso')->firstOrFail();

    expect($guestDonation->user_id)->toBeNull()
        ->and($guestDonation->adoption_application_id)->toBeNull()
        ->and($guestDonation->payment_status)->toBe('pending')
        ->and($guestDonation->amount)->toBe(100000);

    Storage::disk('public')->assertExists($guestDonation->proof_of_payment);

    // 2. Adopter submits voluntary donation linked to an adoption application
    $application = AdoptionApplication::create([
        'user_id' => $adopter->id,
        'animal_id' => $animal->id,
        'phone' => '081234567890',
        'address' => 'Jl. Solo KM 6',
        'reason_for_adoption' => 'Sudah siap merawat Milo dengan baik.',
        'status' => 'pending',
    ]);

    $adopterProof = fakePngUpload('bukti-adopter.png');

    $this->actingAs($adopter)->post(route('public.donations.store'), [
        'adoption_application_id' => $application->id,
        'amount' => 50000,
        'payment_method' => 'qris',
        'proof_of_payment' => $adopterProof,
        'notes' => 'Donasi sukarela vaksinasi.',
    ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('adopter.donations.index'));

    $adopterDonation = Donation::whereBelongsTo($adopter)->firstOrFail();

    expect($adopterDonation->donor_name)->toBe($adopter->name)
        ->and($adopterDonation->donor_email)->toBe($adopter->email)
        ->and($adopterDonation->adoption_application_id)->toBe($application->id)
        ->and($adopterDonation->payment_status)->toBe('pending');

    // Even if adopter's adoption application is rejected or deleted, donation remains intact
    $application->update(['status' => 'rejected']);
    $this->assertDatabaseHas('donations', ['id' => $adopterDonation->id]);

    $application->delete();
    expect($adopterDonation->fresh())->not->toBeNull()
        ->and($adopterDonation->fresh()->adoption_application_id)->toBeNull();

    // 3. Admin verifies guest donation (100.000) and rejects adopter donation (50.000)
    $this->actingAs($admin)
        ->patch(route('admin.donations.verify', $guestDonation))
        ->assertRedirect(route('admin.donations.show', $guestDonation));

    $this->actingAs($admin)
        ->patch(route('admin.donations.reject', $adopterDonation))
        ->assertRedirect(route('admin.donations.show', $adopterDonation));

    expect($guestDonation->fresh()->payment_status)->toBe('verified')
        ->and($adopterDonation->fresh()->payment_status)->toBe('rejected');

    // Admin donations index displays only verified sum (Rp 100.000)
    $this->actingAs($admin)
        ->get(route('admin.donations.index'))
        ->assertOk()
        ->assertSee('Rp 100.000')
        ->assertSee('Budi Santoso');

    // Adopter sees their donation history
    $this->actingAs($adopter)
        ->get(route('adopter.donations.index'))
        ->assertOk()
        ->assertSee('Rp 50.000')
        ->assertSee('Ditolak');
});

test('public catalog renders and adopters cannot access admin screening or donation routes', function () {
    $adopter = makeAdopter();
    $animal = makeAnimal('available', 'Kiwi');

    $this->get(route('public.animals.index'))
        ->assertOk()
        ->assertSee($animal->name);

    $this->get(route('public.animals.show', $animal))
        ->assertOk()
        ->assertSee($animal->name)
        ->assertSee('Masuk untuk Ajukan Adopsi');

    $this->actingAs($adopter)
        ->get(route('public.animals.show', $animal))
        ->assertOk()
        ->assertSee('Ajukan Adopsi '.$animal->name);

    $this->actingAs($adopter)->get(route('admin.adoptions.index'))->assertForbidden();
    $this->actingAs($adopter)->get(route('admin.donations.index'))->assertForbidden();
});

test('database seeder creates admin with admin role, adopter, categories, and sample animals', function () {
    $this->seed();

    $admin = User::where('email', 'admin@pewhouse.com')->firstOrFail();
    $adopter = User::where('email', 'adopter@pewhouse.com')->firstOrFail();

    expect($admin->role)->toBe('admin')
        ->and($adopter->role)->toBe('adopter')
        ->and(Category::count())->toBe(5)
        ->and(Animal::count())->toBe(7);
});
