<?php

use App\Models\Contact;
use App\Models\User;

it('creates a contact with unique email and contact', function () {
    $user = User::factory()->create();

    $payload = [
        'name' => 'Ivo Mazzetti',
        'contact' => '913059837',
        'email' => 'ivo@gmail.com',
    ];

    $response = $this
        ->actingAs($user)
        ->post(route('contacts.store'), $payload);

    $response->assertRedirect(route('contacts.index'));

    $this->assertDatabaseHas('contacts', [
        'name' => 'Ivo Mazzetti',
        'contact' => '913059837',
        'email' => 'ivo@gmail.com',
        'deleted_at' => null,
    ]);
});

it('rejects creating a contact with duplicate email or contact', function () {
    $user = User::factory()->create();

    Contact::create([
        'name' => 'Andre',
        'contact' => '912345678',
        'email' => 'andre@gmail.com',
    ]);

    $payload = [
        'name' => 'Pedro',
        'contact' => '912345678',
        'email' => 'andre@gmail.com',
    ];

    $response = $this
        ->actingAs($user)
        ->from(route('contacts.index'))
        ->post(route('contacts.store'), $payload);

    $response
        ->assertRedirect(route('contacts.index'))
        ->assertSessionHasErrors(['contact', 'email']);
});

it('allows updating a contact without changing unique fields', function () {
    $user = User::factory()->create();

    $contact = Contact::create([
        'name' => 'Andre',
        'contact' => '912345678',
        'email' => 'andre@gmail.com',
    ]);

    $payload = [
        'name' => 'Pedro',
        'contact' => '912345678',
        'email' => 'pedro@gmail.com',
    ];

    $response = $this
        ->actingAs($user)
        ->patch(route('contacts.update', $contact), $payload);

    $response->assertRedirect(route('contacts.index'));

    $this->assertDatabaseHas('contacts', [
        'id' => $contact->id,
        'name' => 'Pedro',
        'contact' => '912345678',
        'email' => 'pedro@gmail.com',
    ]);
});

it('rejects updating a contact to use another contacts email or contact', function () {
    $user = User::factory()->create();

    $first = Contact::create([
        'name' => 'Andre',
        'contact' => '912345678',
        'email' => 'andre@gmail.com',
    ]);

    $second = Contact::create([
        'name' => 'Pedro',
        'contact' => '923456789',
        'email' => 'pedro@gmail.com',
    ]);

    $payload = [
        'name' => 'First User Updated',
        'contact' => $second->contact,
        'email' => $second->email,
    ];

    $response = $this
        ->actingAs($user)
        ->from(route('contacts.edit', $first))
        ->patch(route('contacts.update', $first), $payload);

    $response
        ->assertRedirect(route('contacts.edit', $first))
        ->assertSessionHasErrors(['contact', 'email']);
});

