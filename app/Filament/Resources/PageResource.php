<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            // --- GROUP 1: PAGE CONTENT (Sesuai Foto 1) ---
            Section::make('Page Content')
                ->schema([
                    TextInput::make('title')
                        ->label('Title')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required(),

                    RichEditor::make('content')
                        ->label('Content')
                        ->columnSpanFull(), // Agar editor lebar penuh
                ]),

            // --- GROUP 2: SEO SETTINGS (Sesuai Foto 2 Atas) ---
            Section::make('SEO Settings')
                ->description('Atur meta tags untuk halaman ini')
                ->schema([
                    TextInput::make('meta_title')
                        ->label('Meta title'),

                    Textarea::make('meta_description') // Pakai Textarea agar kotak agak besar
                        ->label('Meta description'),

                    TextInput::make('meta_keywords')
                        ->label('Meta keywords'),
                ]),

            // --- GROUP 3: PUBLISHING (Sesuai Foto 2 Bawah) ---
            Section::make('Publishing')
                ->schema([
                    Toggle::make('is_published')
                        ->label('Is published')
                        ->default(false),

                    DatePicker::make('published_at')
                        ->label('Published at'),
                ])
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('slug')->color('gray'),
            ToggleColumn::make('is_published')->label('Active'),
            TextColumn::make('published_at')->date()->sortable(),
        ])
        ->filters([/* ... */])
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
