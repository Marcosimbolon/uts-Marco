<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingSeoResource\Pages;
use App\Filament\Resources\SettingSeoResource\RelationManagers;
use App\Models\SettingSeo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class SettingSeoResource extends Resource
{
    protected static ?string $model = SettingSeo::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Kita bagi jadi 2 kolom biar mirip gambar S2.jpg
            Grid::make(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Global Meta Title')
                        ->placeholder('Contoh: Website Berita Kampus')
                        ->required(),

                    Textarea::make('meta_description')
                        ->label('Global Meta Description')
                        ->rows(2), // Agar tingginya pas
                    
                    TextInput::make('keywords')
                        ->label('Keywords (pisahkan dengan koma)'),

                    TextInput::make('robots')
                        ->label('Robots')
                        ->default('index, follow')
                        ->placeholder('index, follow'),
                ])
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('title')
                ->label('Title')
                ->searchable(),

            TextColumn::make('meta_description')
                ->label('Meta description')
                ->limit(50), // Membatasi panjang teks biar rapi

            TextColumn::make('updated_at')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([
            //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettingSeos::route('/'),
            'create' => Pages\CreateSettingSeo::route('/create'),
            'edit' => Pages\EditSettingSeo::route('/{record}/edit'),
        ];
    }
}
