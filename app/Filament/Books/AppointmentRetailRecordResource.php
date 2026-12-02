<?php

namespace App\Filament\Books;

use App\Filament\Books\AppointmentRetailRecordResource\Pages;
use App\Models\AppointmentRetailRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AppointmentRetailRecordResource extends Resource
{
    protected static ?string $model = AppointmentRetailRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Appointment Retail';

    protected static ?string $modelLabel = 'Appointment Retail';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('visit_title')->label('Visit')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('booked_for')->label('Booked for'),
                Forms\Components\TextInput::make('duration_min')->label('Minutes')->numeric(),
                Forms\Components\Select::make('visit_state')->label('Visit state')->options(['requested' => 'Requested', 'confirmed' => 'Confirmed', 'done' => 'Done', 'missed' => 'Missed'])->required(),
                Forms\Components\Toggle::make('reminder_sent')->label('Reminder sent'),
                Forms\Components\Textarea::make('floor_note')->label('Floor note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('visit_title')->label('Visit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('booked_for')->label('Booked for')->date()->sortable(),
                Tables\Columns\TextColumn::make('duration_min')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_state')->label('Visit state')->badge()->searchable(),
                Tables\Columns\IconColumn::make('reminder_sent')->label('Reminder sent')->boolean(),
                Tables\Columns\TextColumn::make('floor_note')->label('Floor note')->limit(40)->toggleable(),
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
