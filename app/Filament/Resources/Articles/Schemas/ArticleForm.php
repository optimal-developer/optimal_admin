<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;
use Filament\Notifications\Notification;


class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                Select::make('article_category_id')
                    ->label('Kategori Artikel')
                    ->placeholder('Pilih Kategori Artikel')
                    ->options(\App\Models\ArticleCategory::whereNotNull('category')->pluck('category', 'id'))
                    ->suffixAction(
                        Action::make('add_new_category')
                            ->label('Tambah Kategori Baru')
                            ->icon('heroicon-o-plus-circle')
                            ->modalHeading('Tambah Kategori Baru')
                            ->modalSubmitActionLabel('Tambah')
                            ->modalCancelActionLabel('Batal')
                            ->schema([
                                TextInput::make('category')
                                    ->label('Nama Kategori')
                                    ->required(),
                            ])
                            ->action(function (array $data, $get, $set) {
                                $newCategory = \App\Models\ArticleCategory::create([
                                    'slug' => Uuid::uuid4()->toString(),
                                    'category' => $data['category'],
                                    'description' => $data['category'],
                                    'created_by' => auth('web')->user()->id,
                                    'created_at' => now(),
                                ]);

                                $currentSelection = $get('article_category_id');
                                if (! is_array($currentSelection)) {
                                    $currentSelection = null;
                                }
                                $currentSelection = $newCategory->id;
                                $set('article_category_id', $currentSelection);
                            })
                    )
                    ->required(),
                TextInput::make('title')->label('Judul Artikel')
                    ->required(),
                Textarea::make('short_description')->label('Ringkasan Artikel')->columnSpanFull()
                    ->maxLength(200)
                    ->helperText('Maksimal 200 karakter')
                    ->required(),
                RichEditor::make('description')->label('Isi Artikel')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->columnSpanFull()
                    ->label('Gambar Artikel')
                    ->disk('public')
                    ->directory('articles')
                    ->visibility('public'),
                RichEditor::make('source_article')->label('Sumber Artikel')
                    ->columnSpanFull(),
                Hidden::make('created_by')->default(auth('web')->user()->id)
                    ->required(),
                Hidden::make('updated_by')->default(auth('web')->user()->id),
                Toggle::make('is_active')->label('Aktif')
                    ->inline(false)
                    ->required(),
            ]);
    }
}
