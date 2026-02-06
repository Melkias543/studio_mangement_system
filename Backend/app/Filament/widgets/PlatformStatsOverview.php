<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Studio;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\Carbon;

class PlatformStatsOverview extends BaseWidget
{
    protected static ?int $sort = 0;
    
    protected int | string | array $columnSpan = 'full';

    protected function getCards(): array
    {
        $totalStudios = Studio::query()->count();
        $totalUsers = User::query()->count();
        $totalBookings = Booking::query()->count();

        $totalRevenue = (float) Booking::query()->sum('total_price');
        $thisWeekRevenue = (float) Booking::query()
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('total_price');
        $thisMonthRevenue = (float) Booking::query()
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_price');

        $thisMonthBookings = Booking::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $lastMonthBookings = Booking::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        $bookingGrowth = $lastMonthBookings > 0 ? (($thisMonthBookings - $lastMonthBookings) / $lastMonthBookings) * 100 : 0;

        $avgBookingValue = $totalBookings > 0 ? $totalRevenue / $totalBookings : 0;

        return [
            Card::make('Total Studios', number_format($totalStudios))
                ->description('Active studios in the platform')
                ->descriptionIcon('heroicon-o-building-office')
                ->color('primary')
                ->extraAttributes(['class' => 'min-h-24']),

            Card::make('Platform Revenue', '$' . number_format($totalRevenue, 2))
                ->description('This Week: $' . number_format($thisWeekRevenue, 0) . ' | This Month: $' . number_format($thisMonthRevenue, 0))
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('success'),

            Card::make('Total Users', number_format($totalUsers))
                ->description('Registered platform users')
                ->descriptionIcon('heroicon-o-users')
                ->color('info'),

            Card::make('Total Bookings', number_format($totalBookings))
                ->description('This Month: ' . $thisMonthBookings . ' (' . ($bookingGrowth >= 0 ? '+' : '') . number_format($bookingGrowth, 1) . '%)')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('warning'),

            Card::make('Avg Booking Value', '$' . number_format($avgBookingValue, 2))
                ->description('Average revenue per booking')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color('gray'),
        ];
    }
}


