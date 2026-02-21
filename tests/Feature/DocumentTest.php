<?php

use App\Models\User;
use App\Models\Department;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// test user register baru 
test('user can register', function () {
    // Ambil department pertama dari DB sbb registration perlukan department_id
    $department = Department::first();

    // hantar data registration ke API
    $response = $this->postJson('/api/v1/register', [
        'name' => 'Test User',
        'email' => 'testuser' . time() . '@abc.com', // time() untuk simpan unique email
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'department_id' => $department->id,
        'role' => 'employee',
    ]);

    // Pastikan status 201 created & check format JSON yang kita dapat
    $response->assertStatus(201)
        ->assertJsonStructure([
            'message',
            'user' => ['id', 'name', 'email', 'role'],
            'token', // Lepas register kena terus dapat token
        ]);
});

//Test 2 user login
test('user can login', function () {
    // Try login guna akaun admin yang sedia ada dalam seeder
    $response = $this->postJson('/api/v1/login', [
        'email' => 'admin@abc.com',
        'password' => 'password',
    ]);

    // Check kalau login berjaya (200 OK)
    $response->assertStatus(200)
        ->assertJsonStructure([
            'message',
            'user' => ['id', 'name', 'email', 'role'],
            'token',
        ]);
});

// Test 3 user logout
test('user can logout', function () {
    // Cari user admin, manual create token untuk dia
    $user = User::where('email', 'admin@abc.com')->first();
    $token = $user->createToken('test-token')->plainTextToken;

    // Hantar Bearer token dalam header
    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/v1/logout');

    $response->assertStatus(200)
        ->assertJson(['message' => 'Logout successful']);
});

// test 4 user upload document

test('manager can upload document', function () {
    // Guna "fake" storage supaya file tak betul-betul masuk dalam folder storage kita
    Storage::fake('public');

    // Cari user yang ada role 'manager' guna method Spatie
    $manager = User::role('manager')->first();
    $token = $manager->createToken('test-token')->plainTextToken;

    $category = Category::first();
    // Buat file PDF  untuk test upload
    $file = UploadedFile::fake()->create('test-document.pdf', 1024, 'application/pdf');

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/v1/documents', [
        'title' => 'Test Document',
        'description' => 'Test description',
        'file' => $file,
        'category_id' => $category->id,
        'department_id' => $manager->department_id,
        'access_level' => 'public',
    ]);

    // Check kalau document berjaya save (201 Created)
    $response->assertStatus(201)
        ->assertJsonStructure([
            'message',
            'document' => ['id', 'title', 'file_name', 'file_type'],
        ]);
});

// test 5 Employee Takleh Upload
test('employee cannot upload document', function () {
    Storage::fake('public');

    // Cari user role 'employee'
    $employee = User::role('employee')->first();
    $token = $employee->createToken('test-token')->plainTextToken;

    $category = Category::first();
    $file = UploadedFile::fake()->create('test-document.pdf', 1024, 'application/pdf');

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/v1/documents', [
        'title' => 'Test Document',
        'file' => $file,
        'category_id' => $category->id,
        'department_id' => $employee->department_id,
        'access_level' => 'public',
    ]);

    // Mesti dapat 403 sbb employee takde permission upload
    $response->assertStatus(403);
});

// Test 6 Search Document
test('user can search documents', function () {
    $user = User::where('email', 'admin@abc.com')->first();
    $token = $user->createToken('test-token')->plainTextToken;

    // Try search guna keyword 'Employee Handbook'
    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/documents?search=policy');

    $response->assertStatus(200)
        ->assertJsonStructure(['total', 'documents']);

    // Pastikan sistem memang jumpa sekurang-kurangnya 1 document
    expect($response->json('total'))->toBeGreaterThan(0);
});

// Test 7 Filter Ikut Category
test('user can filter documents by category', function () {
    $user = User::where('email', 'admin@abc.com')->first();
    $token = $user->createToken('test-token')->plainTextToken;

    $category = Category::first();

    // Request list document tapi filter ikut category_id
    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/documents?category_id=' . $category->id);

    $response->assertStatus(200);

    // Loop semua result & pastikan ID category memang sama dengan yang kita filter
    $documents = $response->json('documents');
    foreach ($documents as $document) {
        expect($document['category']['id'])->toBe($category->id);
    }
});

// TEST 8 Admin Delete Document
test('admin can delete any document', function () {
    $admin = User::role('admin')->first();
    $token = $admin->createToken('test-token')->plainTextToken;

    // Cari document yang dipunyai oleh orang lain selain dari admin)
    $document = Document::where('uploaded_by', '!=', $admin->id)->first();

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->deleteJson('/api/v1/documents/' . $document->id);

    $response->assertStatus(200)
        ->assertJson(['message' => 'Document deleted successfully']);
});