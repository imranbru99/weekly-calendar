<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WeekEventResource\Pages;
use App\Models\WeekEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WeekEventResource extends Resource
{
    protected static ?string $model = WeekEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationLabel = 'Week';

    protected static ?string $modelLabel = 'Weekly Calendar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Select::make('weekday')->label('Day')->options(['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'])->required(),
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\TextInput::make('time_word')->label('Time')->required()->maxLength(180),
                Forms\Components\Toggle::make('out')->label('Out of home'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('weekday')->label('Day')->badge()->searchable(),
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('time_word')->label('Time')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('out')->label('Out of home')->boolean(),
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
