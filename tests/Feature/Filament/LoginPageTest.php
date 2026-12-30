<?php

use App\Filament\Pages\Auth\Login;
use Livewire\Livewire;

it('renders the Filament login page in Portuguese', function () {
    Livewire::test(Login::class)
        ->assertSee('Acesse o painel administrativo')
        ->assertSee('Entre com suas credenciais para gerenciar o conteúdo do blog.')
        ->assertSee('E-mail')
        ->assertSee('Senha')
        ->assertSee('Manter conectado')
        ->assertSee('Entrar');
});
