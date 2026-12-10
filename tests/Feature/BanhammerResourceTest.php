<?php

use Filament\Facades\Filament;
use Gerenuk\FilamentBanhammer\Resources\BanhammerResource;
use Gerenuk\FilamentBanhammer\Resources\BanhammerResource\Pages\ListBanhammers;
use Livewire\Livewire;
use Mchev\Banhammer\Models\Ban;
use Workbench\App\Models\User;

it('uses the configured ban model', function () {
    expect(BanhammerResource::getModel())->toBe(Ban::class);
});

it('registers the index page', function () {
    expect(BanhammerResource::getPages())->toHaveKey('index');
});

it('is registered on the panel by the plugin', function () {
    expect(Filament::getPanel('admin')->getResources())->toContain(BanhammerResource::class);
});

it('shows who created each ban', function () {
    $admin = User::create(['name' => 'Alice']);
    $ban = User::create(['name' => 'Bob'])->ban([
        'created_by_type' => $admin->getMorphClass(),
        'created_by_id' => $admin->getKey(),
    ]);

    Livewire::test(ListBanhammers::class)
        ->assertTableColumnFormattedStateSet('created_by_id', 'Alice', $ban);
});
