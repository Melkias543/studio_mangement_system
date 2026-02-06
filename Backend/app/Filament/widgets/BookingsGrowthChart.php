<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class BookingsGrowthChart extends ChartWidget
{
    protected static ?string $heading = '📊 Bookings Growth Trend';
    
    protected static ?string $description = 'Monitor booking volume and growth patterns over the last 6 months';
    
    protected static ?int $sort = 2;
    
    protected int | string | array $columnSpan = [
        'sm' => 1,
        'md' => 1,
        'lg' => 1,
        'xl' => 1,
    ];

    protected function getData(): array
    {
        $labels = [];
        $data = [];
        $totalBookings = 0;

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->format('M Y');
            $monthlyBookings = Booking::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $data[] = $monthlyBookings;
            $totalBookings += $monthlyBookings;
        }

        // Calculate growth percentage
        $currentMonth = $data[count($data) - 1];
        $previousMonth = $data[count($data) - 2] ?? 0;
        $growthPercentage = $previousMonth > 0 ? (($currentMonth - $previousMonth) / $previousMonth) * 100 : 0;

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Monthly Bookings',
                    'data' => $data,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.08)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 3,
                    'tension' => 0.4,
                    'fill' => true,
                    'pointBackgroundColor' => 'rgb(59, 130, 246)',
                    'pointBorderColor' => '#ffffff',
                    'pointBorderWidth' => 3,
                    'pointRadius' => 8,
                    'pointHoverRadius' => 12,
                    'pointHoverBackgroundColor' => 'rgb(59, 130, 246)',
                    'pointHoverBorderColor' => '#ffffff',
                    'pointHoverBorderWidth' => 4,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'interaction' => [
                'mode' => 'index',
                'intersect' => false,
            ],
            'scales' => [
                'x' => [
                    'display' => true,
                    'title' => [
                        'display' => true,
                        'text' => 'Month',
                        'font' => [
                            'size' => 14,
                            'weight' => '600',
                        ],
                        'color' => '#64748b',
                    ],
                    'grid' => [
                        'display' => true,
                        'color' => 'rgba(100, 116, 139, 0.1)',
                        'drawBorder' => false,
                    ],
                    'ticks' => [
                        'font' => [
                            'size' => 12,
                        ],
                        'color' => '#64748b',
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'display' => true,
                    'title' => [
                        'display' => true,
                        'text' => 'Number of Bookings',
                        'font' => [
                            'size' => 14,
                            'weight' => '600',
                        ],
                        'color' => '#64748b',
                    ],
                    'grid' => [
                        'display' => true,
                        'color' => 'rgba(100, 116, 139, 0.1)',
                        'drawBorder' => false,
                    ],
                    'ticks' => [
                        'font' => [
                            'size' => 12,
                        ],
                        'color' => '#64748b',
                        'callback' => 'function(value) { return value; }',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                    'align' => 'start',
                    'labels' => [
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                        'font' => [
                            'size' => 14,
                            'weight' => '600',
                        ],
                        'color' => '#1e293b',
                        'padding' => 20,
                    ],
                ],
                'tooltip' => [
                    'enabled' => true,
                    'mode' => 'index',
                    'intersect' => false,
                    'backgroundColor' => 'rgba(255, 255, 255, 0.95)',
                    'titleColor' => '#1e293b',
                    'bodyColor' => '#64748b',
                    'borderColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderWidth' => 1,
                    'cornerRadius' => 12,
                    'displayColors' => true,
                    'titleFont' => [
                        'size' => 14,
                        'weight' => '600',
                    ],
                    'bodyFont' => [
                        'size' => 13,
                        'weight' => '500',
                    ],
                    'padding' => 12,
                    'callbacks' => [
                        'title' => 'function(context) { return context[0].label; }',
                        'label' => 'function(context) { return context.dataset.label + ": " + context.parsed.y + " bookings"; }',
                    ],
                ],
            ],
        ];
    }
}


