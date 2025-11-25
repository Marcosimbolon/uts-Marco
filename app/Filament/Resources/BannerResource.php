<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use Filament\Forms;
// --- Paste Kode Di Bawah Ini ---
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form; 
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
// -------------------------------
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

    // ... kodingan selanjutnya ...

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Section::make('Banner Details')
                ->schema([
                    // Input Gambar
                    FileUpload::make('image')
                        ->label('Banner Image')
                        ->image() // Memastikan hanya file gambar
                        ->directory('banners') // Folder penyimpanan di storage/app/public/banners
                        ->required()
                        ->columnSpanFull(),

                    // Input Judul
                    TextInput::make('title')
                        ->label('Title')
                        ->placeholder('Promo Diskon 50%')
                        ->maxLength(255),
                    
                    // Input Alt Text (Opsional)
                    TextInput::make('alt_text')
                        ->label('Alt Text'),

                    // Switch Aktif/Nonaktif
                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ])
        ]);
}
            
    

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
        ImageColumn::make('image')
                ->label('Preview')
                ->square(),

            // Menampilkan Judul
            TextColumn::make('title')
                ->searchable()
                ->sortable(),

            // Toggle Switch Langsung di Tabel
            ToggleColumn::make('is_active')
                ->label('Active'),

            TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
