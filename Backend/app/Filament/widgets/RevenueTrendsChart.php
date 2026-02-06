<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class RevenueTrendsChart extends ChartWidget
{
    protected static ?string $heading = '📈 Monthly Revenue Trends';
    
    protected static ?string $description = 'Track revenue performance over the last 6 months with detailed insights';
    
    protected static ?int $sort = 1;
    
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
        $totalRevenue = 0;

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->format('M Y');
            $monthlyRevenue = (float) Booking::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_price');
            $data[] = $monthlyRevenue;
            $totalRevenue += $monthlyRevenue;
        }

        // Calculate growth percentage
        $currentMonth = $data[count($data) - 1];
        $previousMonth = $data[count($data) - 2] ?? 0;
        $growthPercentage = $previousMonth > 0 ? (($currentMonth - $previousMonth) / $previousMonth) * 100 : 0;

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Monthly Revenue',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(99, 102, 241, 0.7)',
                        'rgba(99, 102, 241, 0.6)',
                        'rgba(99, 102, 241, 0.5)',
                        'rgba(99, 102, 241, 0.4)',
                        'rgba(99, 102, 241, 0.3)',
                    ],
                    'borderColor' => 'rgb(99, 102, 241)',
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                    'hoverBackgroundColor' => [
                        'rgba(99, 102, 241, 0.9)',
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(99, 102, 241, 0.7)',
                        'rgba(99, 102, 241, 0.6)',
                        'rgba(99, 102, 241, 0.5)',
                        'rgba(99, 102, 241, 0.4)',
                    ],
                    'hoverBorderColor' => 'rgb(99, 102, 241)',
                    'hoverBorderWidth' => 3,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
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
                        'text' => 'Revenue ($)',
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
                        'callback' => 'function(value) { return "$" + value.toLocaleString(); }',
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
                        'pointStyle' => 'rect',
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
                    'borderColor' => 'rgba(16, 185, 129, 0.2)',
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
                        'label' => 'function(context) { return "Revenue: $" + context.parsed.y.toLocaleString(); }',
                    ],
                ],
            ],
        ];
    }
}


