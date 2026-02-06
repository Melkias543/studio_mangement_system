<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueInsightsChart extends ChartWidget
{
    protected static ?string $heading = '💡 Revenue Insights & Trends';
    
    protected static ?string $description = 'Weekly analysis of revenue, bookings, and average booking values';
    
    protected static ?int $sort = 4;
    
    protected int | string | array $columnSpan = [
        'sm' => 1,
        'md' => 2,
        'lg' => 2,
        'xl' => 2,
    ];

    protected function getData(): array
    {
        $labels = [];
        $revenueData = [];
        $bookingCountData = [];
        $averageBookingValue = [];

        // Get data for the last 12 weeks
        for ($i = 11; $i >= 0; $i--) {
            $weekStart = now()->subWeeks($i)->startOfWeek();
            $weekEnd = now()->subWeeks($i)->endOfWeek();
            
            $labels[] = $weekStart->format('M j');
            
            $weekBookings = Booking::whereBetween('created_at', [$weekStart, $weekEnd]);
            $weekRevenue = (float) $weekBookings->sum('total_price');
            $weekCount = $weekBookings->count();
            
            $revenueData[] = $weekRevenue;
            $bookingCountData[] = $weekCount;
            $averageBookingValue[] = $weekCount > 0 ? $weekRevenue / $weekCount : 0;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Weekly Revenue',
                    'data' => $revenueData,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.08)',
                    'borderColor' => 'rgb(16, 185, 129)',
                    'borderWidth' => 3,
                    'tension' => 0.4,
                    'fill' => true,
                    'pointBackgroundColor' => 'rgb(16, 185, 129)',
                    'pointBorderColor' => '#ffffff',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 6,
                    'pointHoverRadius' => 8,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Bookings Count',
                    'data' => $bookingCountData,
                    'type' => 'bar',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.3)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 1,
                    'borderRadius' => 4,
                    'borderSkipped' => false,
                    'yAxisID' => 'y1',
                ],
                [
                    'label' => 'Avg Booking Value',
                    'data' => $averageBookingValue,
                    'type' => 'line',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'borderColor' => 'rgb(245, 158, 11)',
                    'borderWidth' => 3,
                    'tension' => 0.4,
                    'pointBackgroundColor' => 'rgb(245, 158, 11)',
                    'pointBorderColor' => '#ffffff',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 6,
                    'pointHoverRadius' => 8,
                    'yAxisID' => 'y2',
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
                        'text' => 'Week',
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
                'y2' => [
                    'type' => 'linear',
                    'display' => false,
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
                            let label = context.dataset.label || "";
                            if (label) {
                                label += ": ";
                            }
                            if (context.parsed.y !== null) {
                                if (label.includes("Revenue") || label.includes("Value")) {
                                    label += "$" + context.parsed.y.toFixed(2);
                                } else {
                                    label += context.parsed.y;
                                }
                            }
                            return label;
                        }',
                    ],
                ],
            ],
        ];
    }
}
