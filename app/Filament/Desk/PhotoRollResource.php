<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PhotoRollResource\Pages;
use App\Models\PhotoRoll;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PhotoRollResource extends Resource
{
    protected static ?string $model = PhotoRoll::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Photos';

    protected static ?string $modelLabel = 'Photo Organizer';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('roll')->label('Roll')->required()->maxLength(180),
                Forms\Components\TextInput::make('year')->label('Year')->numeric(),
                Forms\Components\TextInput::make('count')->label('Count')->numeric(),
                Forms\Components\Toggle::make('off_camera')->label('Off the camera'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('roll')->label('Roll')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('year')->label('Year')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('count')->label('Count')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('off_camera')->label('Off the camera')->boolean(),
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
