<?php

namespace App\Filament\User\Pages;

use Filament\Pages\Page;

class MyCustomPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Logbook Mahasiswa';

    protected static ?string $title = 'Logbook Mahasiswa';

    protected static ?string $slug = 'logbook-mahasiswa';

    protected static string $view = 'filament.user.pages.my-custom-page';

    // Supaya muncul di sidebar user
    protected static ?string $navigationGroup = 'Akademik';
}
