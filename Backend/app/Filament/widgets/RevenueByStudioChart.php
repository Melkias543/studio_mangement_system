<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Studio;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueByStudioChart extends ChartWidget
{
    protected static ?string $heading = '🏢 Revenue by Studio';
    
    protected static ?string $description = 'Compare revenue performance and booking counts across all studios';
    
    protected static ?int $sort = 3;
    
    protected int | string | array $columnSpan = [
        'sm' => 1,
        'md' => 2,
        'lg' => 2,
        'xl' => 2,
    ];

    protected function getData(): array
    {
        $studios = Studio::with(['bookings' => function ($query) {
            $query->where('created_at', '>=', now()->subMonths(6));
        }])->get();

        $labels = [];
        $revenueData = [];
        $bookingCountData = [];
        $colors = [
            'rgba(59, 130, 246, 0.8)',   // Blue
            'rgba(16, 185, 129, 0.8)',   // Green
            'rgba(245, 158, 11, 0.8)',   // Amber
            'rgba(239, 68, 68, 0.8)',    // Red
            'rgba(168, 85, 247, 0.8)',   // Purple
            'rgba(6, 182, 212, 0.8)',    // Cyan
            'rgba(236, 72, 153, 0.8)',   // Pink
            'rgba(34, 197, 94, 0.8)',    // Emerald
        ];

        $borderColors = [
            'rgb(59, 130, 246)',   // Blue
            'rgb(16, 185, 129)',   // Green
            'rgb(245, 158, 11)',   // Amber
            'rgb(239, 68, 68)',    // Red
            'rgb(168, 85, 247)',   // Purple
            'rgb(6, 182, 212)',    // Cyan
            'rgb(236, 72, 153)',   // Pink
            'rgb(34, 197, 94)',    // Emerald
        ];

        foreach ($studios as $index => $studio) {
            $labels[] = $studio->name;
            $revenue = $studio->bookings->sum('total_price');
            $revenueData[] = (float) $revenue;
            $bookingCountData[] = $studio->bookings->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Revenue ($)',
                    'data' => $revenueData,
                    'backgroundColor' => array_slice($colors, 0, count($labels)),
                    'borderColor' => array_slice($borderColors, 0, count($labels)),
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Bookings Count',
                    'data' => $bookingCountData,
                    'type' => 'line',
                    'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                    'borderColor' => 'rgb(139, 92, 246)',
                    'borderWidth' => 3,
                    'tension' => 0.4,
                    'pointBackgroundColor' => 'rgb(139, 92, 246)',
                    'pointBorderColor' => '#ffffff',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 6,
                    'pointHoverRadius' => 8,
                    'yAxisID' => 'y1',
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
                        'text' => 'Studio',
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
                        'maxRotation' => 45,
                    ],
                ],
                'y' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'left',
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
                'y1' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'right',
                    'title' => [
                        'display' => true,
                        'text' => 'Bookings Count',
                        'font' => [
                            'size' => 14,
                            'weight' => '600',
                        ],
                        'color' => '#64748b',
                    ],
                    'grid' => [
                        'drawOnChartArea' => false,
                    ],
                    'ticks' => [
                        'font' => [
                            'size' => 12,
                        ],
                        'color' => '#64748b',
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
                        'label' => 'function(context) { 
                            if (context.dataset.label.includes("Revenue")) {
                                return "Revenue: $" + context.parsed.y.toLocaleString();
                            } else {
                                return "Bookings: " + context.parsed.y;
                            }
                        }',
                    ],
                ],
            ],
        ];
    }
}
