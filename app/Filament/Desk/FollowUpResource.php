<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FollowUpResource\Pages;
use App\Models\FollowUp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FollowUpResource extends Resource
{
    protected static ?string $model = FollowUp::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell';

    protected static ?string $navigationLabel = 'Follow-ups';

    protected static ?string $modelLabel = 'Follow Up Reminder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('person')->label('Person')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('when_at')->label('When'),
                Forms\Components\TextInput::make('reason')->label('Reason')->required()->maxLength(180),
                Forms\Components\Toggle::make('done')->label('Done'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('when_at')->label('When')->date()->sortable(),
                Tables\Columns\TextColumn::make('reason')->label('Reason')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('done')->label('Done')->boolean(),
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
