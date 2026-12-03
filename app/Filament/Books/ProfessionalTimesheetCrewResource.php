<?php

namespace App\Filament\Books;

use App\Filament\Books\ProfessionalTimesheetCrewResource\Pages;
use App\Models\ProfessionalTimesheetCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfessionalTimesheetCrewResource extends Resource
{
    protected static ?string $model = ProfessionalTimesheetCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Lagos';

    protected static ?string $modelLabel = 'Crew · Lagos';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('role_title')->label('Role title')->required()->maxLength(180),
                Forms\Components\TextInput::make('hourly_rate')->label('Hourly rate')->numeric(),
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\TextInput::make('station_name')->label('Station')->required()->maxLength(180),
                Forms\Components\TextInput::make('badge_code')->label('Badge')->required()->maxLength(180),
                Forms\Components\TextInput::make('emergency_name')->label('Emergency contact')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('role_title')->label('Role title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hourly_rate')->label('Hourly rate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('station_name')->label('Station')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('badge_code')->label('Badge')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('emergency_name')->label('Emergency contact')->searchable()->sortable(),
            ])
            ->actions([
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
