<?php

use App\Filament\Resources\UserResource;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

it('allows administrators to create and edit users from Filament', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Usuário novo',
            'email' => 'novo@example.com',
            'password' => 'senha-segura-123',
            'role' => 'user',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::where('email', 'novo@example.com')->firstOrFail();
    expect(Hash::check('senha-segura-123', $user->password))->toBeTrue();

    Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
        ->fillForm([
            'name' => 'Usuário atualizado',
            'email' => $user->email,
            'password' => '',
            'role' => 'admin',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $user->refresh();
    expect($user->name)->toBe('Usuário atualizado')
        ->and($user->role)->toBe('admin')
        ->and(Hash::check('senha-segura-123', $user->password))->toBeTrue();
});

it('allows any authenticated panel user to access user management', function () {
    $this->actingAs(User::factory()->create(['role' => 'user']));

    expect(UserResource::canViewAny())->toBeTrue()
        ->and(UserResource::canCreate())->toBeTrue()
        ->and(UserResource::canEdit(User::factory()->make()))->toBeTrue();
});
