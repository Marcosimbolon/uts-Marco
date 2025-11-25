<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Category Blogs';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Section::make('Category Details')
                ->schema([
                    // Input Nama (Otomatis buat Slug saat diketik)
                    TextInput::make('name')
                        ->label('Category Name')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                    TextInput::make('slug')
                        ->required()
                        ->disabled() // Supaya user tidak asal ubah, atau hapus baris ini jika ingin bisa diedit
                        ->dehydrated(), // Tetap dikirim ke database meski disabled

                    // Input Gambar (Mirip Banners)
                   FileUpload::make('image')
                 ->label('Category Image')
                 ->image()
                 ->directory('categories')
                 ->disk('public') // Pastikan simpan di disk public
                 ->maxSize(2048) // Batasi maksimal 2MB (agar tidak lemot)
                 ->imageEditor() // Fitur tambahan: Bisa crop/potong gambar sebelum upload
                 ->columnSpanFull(),

                    // Switch Aktif
                    Toggle::make('is_visible')
                        ->label('Visible to public')
                        ->default(true),
                ])
        ]);
}


    public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Tampilkan Gambar Kecil
            ImageColumn::make('image')
                ->label('Icon')
                ->circular(),

            // Tampilkan Nama
            TextColumn::make('name')
                ->searchable()
                ->sortable()
                ->weight('bold'),

            // Tampilkan Slug (HAPUS bagian ->italic() supaya tidak error)
            TextColumn::make('slug')
                ->color('gray'),

            // Toggle Switch
            ToggleColumn::make('is_visible')
                ->label('Visible'),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
