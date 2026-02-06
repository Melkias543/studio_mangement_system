<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Filament\Resources\ActivityLogResource\RelationManagers;
use Spatie\Activitylog\Models\Activity;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    
    protected static ?string $navigationLabel = 'Audit Logs';
    
    protected static ?string $modelLabel = 'Audit Log';
    
    protected static ?string $pluralModelLabel = 'Audit Logs';
    
    protected static ?string $navigationGroup = null;
    
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('log_name')
                    ->label('Log Name')
                    ->disabled(),
                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->disabled()
                    ->rows(3),
                Forms\Components\TextInput::make('subject_type')
                    ->label('Subject Type')
                    ->disabled(),
                Forms\Components\TextInput::make('subject_id')
                    ->label('Subject ID')
                    ->disabled(),
                Forms\Components\TextInput::make('causer_type')
                    ->label('Causer Type')
                    ->disabled(),
                Forms\Components\TextInput::make('causer_id')
                    ->label('Causer ID')
                    ->disabled(),
                Forms\Components\KeyValue::make('properties')
                    ->label('Properties')
                    ->disabled(),
                Forms\Components\DateTimePicker::make('created_at')
                    ->label('Timestamp')
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('causer.full_name')
                    ->label('Actor')
                    ->searchable()
                    ->default('System')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state, $record) => $record->causer?->full_name ?? 'System')
                    ->sortable(false),
                Tables\Columns\TextColumn::make('description')
                    ->label('Action')
                    ->searchable()
                    ->limit(50)
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        str_contains($state, 'created') => 'success',
                        str_contains($state, 'updated') => 'warning',
                        str_contains($state, 'deleted') => 'danger',
                        str_contains($state, 'login') => 'info',
                        str_contains($state, 'logout') => 'secondary',
                        default => 'primary',
                    })
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('log_name')
                    ->label('Action Type')
                    ->searchable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        'login' => 'info',
                        'logout' => 'secondary',
                        default => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Target Type')
                    ->searchable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'App\\Models\\User' => 'success',
                        'App\\Models\\Studio' => 'info',
                        'App\\Models\\Booking' => 'warning',
                        'App\\Models\\Equipment' => 'primary',
                        'App\\Models\\StaffProfile' => 'secondary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'App\\Models\\User' => 'User',
                        'App\\Models\\Studio' => 'Studio',
                        'App\\Models\\Booking' => 'Booking',
                        'App\\Models\\Equipment' => 'Equipment',
                        'App\\Models\\StaffProfile' => 'Staff',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('subject_id')
                    ->label('Target ID')
                    ->searchable()
                    ->limit(10),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Timestamp')
                    ->dateTime()
                    ->sortable()
                    ->since(),
                Tables\Columns\TextColumn::make('properties')
                    ->label('Details')
                    ->formatStateUsing(function ($state) {
                        if (is_array($state) && !empty($state)) {
                            return json_encode($state, JSON_PRETTY_PRINT);
                        }
                        return 'No additional details';
                    })
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 100) {
                            return null;
                        }
                        return $state;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject_type')
                    ->label('Target Type')
                    ->options(function () {
                        $subjectTypes = \Spatie\Activitylog\Models\Activity::distinct()->pluck('subject_type')->filter()->toArray();
                        $options = [];
                        foreach ($subjectTypes as $type) {
                            $options[$type] = match ($type) {
                                'App\\Models\\User' => 'User',
                                'App\\Models\\Studio' => 'Studio',
                                'App\\Models\\Booking' => 'Booking',
                                'App\\Models\\Equipment' => 'Equipment',
                                'App\\Models\\StaffProfile' => 'Staff',
                                default => class_basename($type),
                            };
                        }
                        return $options;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn (Builder $query, $value): Builder => $query->where('subject_type', $value)
                        );
                    }),
                Tables\Filters\SelectFilter::make('causer_id')
                    ->label('User')
                    ->options(function () {
                        return \App\Models\User::pluck('full_name', 'id')->toArray();
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn (Builder $query, $value): Builder => $query->where('causer_id', $value)
                        );
                    })
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('From Date'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
                Tables\Filters\Filter::make('recent')
                    ->form([
                        Forms\Components\Select::make('period')
                            ->label('Time Period')
                            ->options([
                                'today' => 'Today',
                                'yesterday' => 'Yesterday',
                                'week' => 'Last 7 days',
                                'month' => 'Last 30 days',
                                'quarter' => 'Last 3 months',
                            ])
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['period'],
                            function (Builder $query, string $period): Builder {
                                return match ($period) {
                                    'today' => $query->whereDate('created_at', today()),
                                    'yesterday' => $query->whereDate('created_at', today()->subDay()),
                                    'week' => $query->where('created_at', '>=', now()->subWeek()),
                                    'month' => $query->where('created_at', '>=', now()->subMonth()),
                                    'quarter' => $query->where('created_at', '>=', now()->subMonths(3)),
                                    default => $query,
                                };
                            }
                        );
                    }),
            ])
            ->searchOnBlur()
            ->persistSearchInSession()
            ->persistColumnSearchesInSession()
            ->searchable()
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                // No bulk actions for audit logs
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
            'view' => Pages\ViewActivityLog::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['causer'])
            ->when(request('search'), function (Builder $query, string $search) {
                return $query->where(function (Builder $query) use ($search) {
                    $query->where('description', 'like', "%{$search}%")
                        ->orWhere('subject_id', 'like', "%{$search}%")
                        ->orWhere('log_name', 'like', "%{$search}%")
                        ->orWhere('subject_type', 'like', "%{$search}%")
                        ->orWhereHas('causer', function (Builder $query) use ($search) {
                            $query->where('full_name', 'like', "%{$search}%");
                        });
                });
            });
    }
}
