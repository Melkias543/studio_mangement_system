<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\PlatformStatsOverview;
use App\Filament\Widgets\BookingsGrowthChart;
use App\Filament\Widgets\RevenueByStudioChart;
use App\Filament\Widgets\RevenueTrendsChart;
use App\Filament\Widgets\RevenueInsightsChart;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            // Row 1: Graph 1 and Graph 2 side by side
            RevenueTrendsChart::class,
            BookingsGrowthChart::class,
            
            // Row 2: Graph 3 full width
            RevenueByStudioChart::class,
            
            // Row 3: Graph 4 full width  
            RevenueInsightsChart::class,
        ];
    }

    public function getColumns(): int | string | array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'lg' => 2,
            'xl' => 2,
        ];
    }

    public function getTitle(): string
    {
        return 'Analytics Dashboard';
    }

    public function getHeading(): string
    {
        return 'Studio Performance Analytics';
    }

    public function getSubheading(): ?string
    {
        return 'Comprehensive insights into revenue trends, booking patterns, and studio performance metrics';
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('refresh')
                ->label('Refresh Data')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action('$refresh'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\PlatformStatsOverview::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int | string | array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'lg' => 4,
            'xl' => 5,
        ];
    }
}


