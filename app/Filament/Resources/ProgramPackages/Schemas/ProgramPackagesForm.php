<?php

namespace App\Filament\Resources\ProgramPackages\Schemas;

use App\Models\IbsnPrograms;
use App\Models\PackageCategory;
use App\Models\PackageType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Action;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProgramPackagesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->label('Slug')->default(Uuid::uuid4()->toString()),
                Select::make('isbn_program_id')
                    ->label('Program')
                    ->options(fn($get) => \App\Models\IbsnPrograms::where('is_active', 1)->pluck('program_name', 'id'))
                    ->placeholder('Pilih Jenis Program')
                    ->live()
                    ->required(),
                Select::make('category_id')
                    ->label('Kategori Paket')
                    ->options(\App\Models\PackageCategory::all()->pluck('name', 'id'))
                    ->placeholder('Pilih Kategori Paket')
                    ->live()
                    ->required(),
                Select::make('package_type_id')
                    ->label('Jenis Paket')
                    ->options(fn($get) => \App\Models\PackageType::where('category_id', $get('category_id'))->pluck('name', 'id'))
                    ->placeholder('Pilih Jenis Paket')
                    ->disabled(fn($get) => $get('category_id') === null)
                    ->live()
                    ->required(),

                TextInput::make('name')->label('Nama Paket')->required(),

                TextArea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                Repeater::make('features')
                    ->table([
                        TableColumn::make('Name Fitur'),
                        TableColumn::make('Keterangan'),
                    ])
                    ->label('Fitur')
                    ->columnSpanFull()
                    ->columns(2)
                    ->reorderableWithDragAndDrop(false)
                    ->schema([
                        TextInput::make('feature')
                            ->label('Nama Attribut')
                            ->required(),
                        TextInput::make('description')->label('Deskripsi')->required(),
                    ]),
                TextInput::make('price')
                    ->label('Harga')
                    ->prefix('Rp ')
                    ->formatStateUsing(fn($state) => '' . number_format($state, 0, '', ''))
                    ->required(),
                TextInput::make('discount')
                    ->label('Diskon')
                    ->prefix('Rp ')
                    ->formatStateUsing(fn($state) => '' . number_format($state, 0, '', ''))
                    ->required(),
                TextInput::make('duration')
                    ->label('Durasi'),

                Toggle::make('is_active')->label('Aktif')->inline(false)->required(),

                // ----------- Start Dynamic Form Fields Repeater -----------
                Section::make('Dynamic Form Fields')
                    ->description('Define the fields for the registration form for this package.')
                    ->schema([
                        Repeater::make('form_fields')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Field Name (e.g., university_name)')
                                    ->required()
                                    ->helperText('This will be the key in the submitted JSON data.'),
                                TextInput::make('label')
                                    ->label('Field Label (e.g., Nama Universitas)')
                                    ->required()
                                    ->helperText('This is what the user sees on the form.'),
                                Select::make('type')
                                    ->label('Field Type')
                                    ->options([
                                        'text' => 'Text Input',
                                        'email' => 'Email Input',
                                        'tel' => 'Phone Number Input',
                                        'textarea' => 'Textarea',
                                        'select' => 'Select Dropdown',
                                        'file' => 'File Upload',
                                        'checkbox' => 'Checkbox',
                                        'repeater' => 'Repeater (Nested Form)',
                                    ])
                                    ->required()
                                    ->reactive() // Make it reactive to dynamically show/hide fields
                                    ->helperText('Choose the HTML input type for this field.'),
                                TextInput::make('placeholder')
                                    ->label('Placeholder (optional)')
                                    ->helperText('Text displayed when the input is empty.'),

                                // New fields for database-driven options
                                Select::make('source_model')
                                    ->label('Source Model (for Select from DB)')
                                    ->options(function () {
                                        $models = ['' => 'None (Hardcoded Options)'];
                                        $path = app_path('Models');
                                        foreach (File::files($path) as $file) {
                                            $modelName = Str::beforeLast($file->getFilename(), '.php');
                                            $fullClassName = 'App\Models\\' . $modelName;
                                            // Optional: Filter out abstract classes or base models
                                            if (class_exists($fullClassName) && ! (new \ReflectionClass($fullClassName))->isAbstract()) {
                                                $models[$fullClassName] = $modelName;
                                            }
                                        }
                                        return $models;
                                    })
                                    ->helperText('Select a model to fetch options from. Leave empty for hardcoded options.')
                                    ->visible(fn (callable $get) => $get('type') === 'select')
                                    ->reactive(),
                                TextInput::make('source_value_column')
                                    ->label('Value Column (for Select from DB)')
                                    ->helperText('e.g., id (The column to use as value in <option> tag).')
                                    ->visible(fn (callable $get) => $get('type') === 'select' && filled($get('source_model'))),
                                TextInput::make('source_label_column')
                                    ->label('Label Column (for Select from DB)')
                                    ->helperText('e.g., name (The column to display as text in <option> tag).')
                                    ->visible(fn (callable $get) => $get('type') === 'select' && filled($get('source_model'))),

                                Textarea::make('options')
                                    ->label('Options (for Select type, one per line)')
                                    ->helperText('Enter each option on a new line. Only for "Select Dropdown" type when no Source Model is specified.')
                                    ->visible(fn (callable $get) => $get('type') === 'select' && blank($get('source_model'))),

                                // New fields for dependent dropdowns
                                TextInput::make('depends_on_field')
                                    ->label('Depends on Field (Name)')
                                    ->helperText('The "name" of the form field this dropdown depends on.')
                                    ->visible(fn (callable $get) => $get('type') === 'select' && filled($get('source_model'))),
                                TextInput::make('depends_on_param')
                                    ->label('Depends on API Parameter Name')
                                    ->helperText('The name of the query parameter to send to the API for the dependent field.')
                                    ->visible(fn (callable $get) => $get('type') === 'select' && filled($get('source_model')) && filled($get('depends_on_field'))),

                                Textarea::make('rules')
                                    ->label('Validation Rules (one rule per line)')
                                    ->helperText('Enter Laravel validation rules, one per line (e.g., required, string, max:255).')
                                    ->required(),
                                Toggle::make('required_frontend')
                                    ->label('Required (Frontend)')
                                    ->helperText('Mark this field as required in the frontend form validation.')
                                    ->default(false)
                                    ->inline(false),
                            ])
                            ->columnSpanFull()
                            ->columns(2)
                            ->reorderableWithDragAndDrop(false)
                            ->defaultItems(0)
                            ->minItems(0)
                            ->collapsed(),
                    ])->columnSpanFull(),
                // ----------- End Dynamic Form Fields Repeater -----------
            ]);
    }
}
