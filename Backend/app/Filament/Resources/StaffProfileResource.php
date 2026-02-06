<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StaffProfileResource\Pages;
use App\Filament\Resources\StaffProfileResource\RelationManagers;
use App\Models\StaffProfile;
use App\Models\User;
use App\Models\Studio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StaffProfileResource extends Resource
{
    protected static ?string $model = StaffProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Staff Member')
                    ->relationship('user', 'full_name')
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn (User $record) => $record->full_name . ' — ' . $record->email)
                    ->required(),
                Forms\Components\Select::make('studio_id')
                    ->label('Assigned Studio')
                    ->relationship('studio', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('staff_role')
                    ->label('Role')
                    ->options([
                        'studio_manager' => 'Studio Manager',
                        'assistant_manager' => 'Assistant Manager',
                        'receptionist' => 'Receptionist',
                        'trainer' => 'Trainer',
                        'cleaner' => 'Cleaner',
                        'fitness_instructor' => 'Fitness Instructor',
                    ])
                    ->required()
                    ->native(false),
                Forms\Components\TextInput::make('hourly_rate')
                    ->label('Hourly Rate')
                    ->numeric()
                    ->prefix('ETB')
                    ->default(0.00),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.full_name')
                    ->label('Staff Member')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('staff_role')
                    ->label('Role')
                    ->badge()
                    ->sortable()
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'studio_manager' => 'Studio Manager',
                        'assistant_manager' => 'Assistant Manager',
                        'receptionist' => 'Receptionist',
                        'trainer' => 'Trainer',
                        'cleaner' => 'Cleaner',
                        'fitness_instructor' => 'Fitness Instructor',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('studio.name')
                    ->label('Assigned Studio')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (StaffProfile $record) => $record->user?->is_blocked ? 'danger' : ($record->is_active ? 'success' : 'warning'))
                    ->state(fn (StaffProfile $record) => $record->user?->is_blocked ? 'Blocked' : ($record->is_active ? 'Active' : 'Suspended')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('staff_role')
                    ->label('Role')
                    ->options([
                        'studio_manager' => 'Studio Manager',
                        'assistant_manager' => 'Assistant Manager',
                        'receptionist' => 'Receptionist',
                        'trainer' => 'Trainer',
                        'cleaner' => 'Cleaner',
                        'fitness_instructor' => 'Fitness Instructor',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status (Active)')
                    ->trueLabel('Active')
                    ->falseLabel('Suspended'),
                Tables\Filters\SelectFilter::make('studio_id')
                    ->label('Assigned Studio')
                    ->relationship('studio', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\Action::make('toggle_block')
                    ->label(fn (StaffProfile $record) => $record->user?->is_blocked ? 'Unblock' : 'Block')
                    ->color(fn (StaffProfile $record) => $record->user?->is_blocked ? 'success' : 'danger')
                    ->requiresConfirmation()
                    ->action(function (StaffProfile $record) {
                        if (!$record->user) return;
                        $record->user->is_blocked = ! $record->user->is_blocked;
                        $record->user->save();
                    }),
                Tables\Actions\Action::make('toggle_active')
                    ->label(fn (StaffProfile $record) => $record->is_active ? 'Suspend' : 'Activate')
                    ->color(fn (StaffProfile $record) => $record->is_active ? 'warning' : 'success')
                    ->requiresConfirmation()
                    ->action(function (StaffProfile $record) {
                        $record->is_active = ! $record->is_active;
                        $record->save();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageStaffProfiles::route('/'),
        ];
    }
}
