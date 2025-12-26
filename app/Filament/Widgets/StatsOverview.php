<?php

namespace App\Filament\Widgets;

use App\Models\Registration;
use App\Models\User;
use App\Models\News;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class StatsOverview extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Siswa', Registration::count())
                ->icon('heroicon-o-academic-cap')
                ->color('success'),

            Card::make('Total Pengguna', User::count())
                ->icon('heroicon-o-users')
                ->color('primary'),

            Card::make('Berita Aktif', News::where('is_active', true)->count())
                ->icon('heroicon-o-newspaper')
                ->color('info'),

            Card::make('Testimoni Aktif', Testimonial::where('is_active', true)->count())
                ->icon('heroicon-o-star')
                ->color('warning'),
        ];
    }
}
