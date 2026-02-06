<x-filament-panels::page>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
        <style>
            .dashboard-container {
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                min-height: 100vh;
                padding: 1rem;
            }
            
            .widget-grid {
                display: grid;
                gap: 1.5rem;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
            
            @media (min-width: 768px) {
                .widget-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
            
            @media (min-width: 1024px) {
                .widget-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
            
            .full-width-widget {
                grid-column: 1 / -1;
            }
        </style>
    @endpush

    <div class="dashboard-container">
        <div class="space-y-6">
            <!-- Header Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach ($this->getHeaderWidgets() as $widget)
                    <div class="widget-card">
                        {{ $widget }}
                    </div>
                @endforeach
            </div>
            
            <!-- Main Charts Grid -->
            <div class="widget-grid">
                <!-- Row 1: Side by Side Charts -->
                <div class="chart-widget">
                    {{ $this->getWidgets()[0] }}
                </div>
                <div class="chart-widget">
                    {{ $this->getWidgets()[1] }}
                </div>
                
                <!-- Row 2: Full Width Chart -->
                <div class="chart-widget full-width-widget">
                    {{ $this->getWidgets()[2] }}
                </div>
                
                <!-- Row 3: Full Width Chart -->
                <div class="chart-widget full-width-widget">
                    {{ $this->getWidgets()[3] }}
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
