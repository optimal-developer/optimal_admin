<?php

namespace App\Filament\Resources\ProgramPackages\Schemas;

use App\Models\IbsnPrograms;
use App\Models\PackageCategory;
use App\Models\PackageType;
use Dom\Text;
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
use Filament\Schemas\Components\Grid;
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
                TextInput::make('name')->label('Nama Paket')->required(),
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
                    ->hidden()
                    ->required(),
                Select::make('package_type_id')
                    ->label('Jenis Paket')
                    ->hidden()
                    ->options(fn($get) => \App\Models\PackageType::where('category_id', $get('category_id'))->pluck('name', 'id'))
                    ->placeholder('Pilih Jenis Paket')
                    ->disabled(fn($get) => $get('category_id') === null)
                    ->live()
                    ->required(),



                TextArea::make('description')
                    ->label('Deskripsi Singkat')
                    ->columnSpanFull(),
                Repeater::make('package_features')
                    ->table([
                        TableColumn::make('Keterangan Paket'),
                    ])
                    ->addActionLabel('Tambah Fitur Paket')
                    ->label('Apa saja yang termasuk dalam paket?')
                    ->columnSpanFull()
                    ->reorderableWithDragAndDrop(false)
                    ->schema([
                        TextInput::make('feature_name')
                            ->label('Keterangan Paket')
                            ->helperText('Masukan Keterangan Paket contoh : Dukungan penuh 24 Jam , Konsultasi Gratis dan lain sebagainya.')
                            ->required(),
                    ]),
                TextInput::make('form_class_name')
                ->label('Form Class Name')
                ->helperText('The class name for this form, e.g., grid-cols-1 md:grid-cols-2 lg:grid-cols-3.')
                ->required(),

                // ----------- Start Dynamic Form Fields Repeater -----------
                Section::make('Dynamic Form Fields')
                    ->description('Define the fields for the registration form for this package.')
                    ->schema([
                        Repeater::make('form_fields')
                            ->label('Form Fields')
                            ->schema([
                                TextInput::make('field_class_name')
                                    ->label('Field Class Name')
                                    ->required()
                                    ->helperText('The class name for this field, e.g., column-span-1 md:col-span-2 lg:col-span-3.'),
                                TextInput::make('name')
                                    ->label('Field Name (e.g., university_name)')
                                    ->required()
                                    ->helperText('This will be the key in the submitted JSON data.'),
                                TextInput::make('label')
                                    ->label('Field Label (e.g., Nama Universitas)')
                                    ->required()
                                    ->helperText('This is what the user sees on the form.'),
                                TextInput::make('placeholder')
                                    ->label('Placeholder (optional)')
                                    ->helperText('Text displayed when the input is empty.'),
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
                                    ->columnSpanFull()
                                    ->reactive() // Make it reactive to dynamically show/hide fields
                                    ->helperText('Choose the HTML input type for this field.'),


                                TextInput::make('upload_url')
                                    ->label('Upload URL')
                                    ->url()

                                    ->helperText('The URL endpoint for the file upload.')
                                    ->visible(fn(callable $get) => $get('type') === 'file'),
                                TextInput::make('relative_path')
                                    ->label('Relative Path')
                                    ->helperText('The relative path for the uploaded file.')
                                    ->visible(fn(callable $get) => $get('type') === 'file'),
                                TextInput::make('accepted_file_types')
                                    ->label('Accepted File Types')
                                    ->helperText('Comma-separated list of file types (e.g., .jpg,.png,.pdf)')
                                    ->visible(fn(callable $get) => $get('type') === 'file'),
                                TextInput::make('max_file_size')
                                    ->label('Max File Size (in MB)')
                                    ->helperText('Maximum file size in megabytes.')
                                    ->visible(fn(callable $get) => $get('type') === 'file'),
                                TextInput::make('file_description')
                                    ->label('Description (optional)')
                                    ->helperText('Additional instructions or notes for the field.')
                                    ->visible(fn(callable $get) => $get('type') === 'file')
                                    ->columnSpanFull(),

                                // New fields for Checkbox onChange effects
                                Select::make('on_change_effect')
                                    ->label('On Change Effect')
                                    ->options([
                                        '' => 'None',
                                        'copy_to_repeater' => 'Copy value to repeater',
                                        'toggle_visibility' => 'Toggle visibility of another field'
                                    ])
                                    ->visible(fn(callable $get) => $get('type') === 'checkbox')
                                    ->reactive(),

                                // Fields for 'copy_to_repeater' effect
                                TextInput::make('copy_source_fields')
                                    ->label('Source Field Names (comma separated)')
                                    ->helperText('e.g., main_author_name,main_author_phone')
                                    ->visible(fn(callable $get) => $get('on_change_effect') === 'copy_to_repeater'),

                                TextInput::make('copy_target_repeater')
                                    ->label('Target Repeater Name')
                                    ->helperText('e.g., members')
                                    ->visible(fn(callable $get) => $get('on_change_effect') === 'copy_to_repeater'),

                                TextInput::make('copy_target_repeater_fields')
                                    ->label('Target Repeater Field Names (comma separated)')
                                    ->helperText('e.g., name,phone')
                                    ->visible(fn(callable $get) => $get('on_change_effect') === 'copy_to_repeater'),

                                // Fields for 'toggle_visibility' effect
                                TextInput::make('toggle_target_field')
                                    ->label('Toggle Target Field (Name)')
                                    ->helperText('Name of another field to show/hide when this checkbox changes.')
                                    ->visible(fn(callable $get) => $get('on_change_effect') === 'toggle_visibility'),

                                Select::make('toggle_effect')
                                    ->label('Toggle Effect')
                                    ->options([
                                        'show_if_checked' => 'Show if checked',
                                        'hide_if_checked' => 'Hide if checked'
                                    ])
                                    ->visible(fn(callable $get) => $get('on_change_effect') === 'toggle_visibility'),


                                // New fields for API-driven options
                                TextInput::make('source_url')
                                    ->label('Source URL (for Select from API)')
                                    ->url()
                                    ->helperText('Provide an API URL to fetch options from. Leave empty for hardcoded options.')
                                    ->visible(fn(callable $get) => $get('type') === 'select')
                                    ->reactive(),

                                TextInput::make('source_value_field')
                                    ->label('Value Field Name')
                                    ->helperText('e.g., id (The field from the API response to use as value).')
                                    ->visible(fn(callable $get) => $get('type') === 'select' && filled($get('source_url'))),

                                TextInput::make('source_label_field')
                                    ->label('Label Field Name')
                                    ->helperText('e.g., name (The field from the API response to use as label).')
                                    ->visible(fn(callable $get) => $get('type') === 'select' && filled($get('source_url'))),

                                Textarea::make('options')
                                    ->label('Options (for Select type, one per line)')
                                    ->helperText('Enter each option on a new line. Only for "Select Dropdown" type when no Source URL is specified.')
                                    ->visible(fn(callable $get) => $get('type') === 'select' && blank($get('source_url'))),

                                // New fields for dependent dropdowns
                                TextInput::make('depends_on_field')
                                    ->label('Depends on Field (Name)')
                                    ->helperText('The "name" of the form field this dropdown depends on.')
                                    ->visible(fn (callable $get) => $get('type') === 'select' && filled($get('source_url'))),
                                TextInput::make('depends_on_param')
                                    ->label('Depends on API Parameter Name')
                                    ->helperText('The name of the query parameter to send to the API for the dependent field.')
                                    ->visible(fn (callable $get) => $get('type') === 'select' && filled($get('source_url')) && filled($get('depends_on_field'))),

                                // New fields for defining a nested repeater's fields
                                TextInput::make('repeater_count_field')
                                    ->label('Repeater Count Field')
                                    ->helperText('The count of the field that will hold the count of nested repeater items.')
                                    ->visible(fn(callable $get) => $get('type') === 'repeater')
                                    ->reactive(),
                                Repeater::make('repeater_fields')
                                    ->label('Fields for Nested Repeater')
                                    ->helperText('Define the fields that will appear in this nested repeater.')
                                    ->visible(fn(callable $get) => $get('type') === 'repeater')
                                    ->schema([
                                        Select::make('type') // Allows defining type for nested fields
                                            ->options([
                                                'text' => 'Text Input',
                                                'email' => 'Email Input',
                                                'tel' => 'Phone Number Input',
                                                'textarea' => 'Textarea',
                                                'select' => 'Select Dropdown',
                                                'file' => 'File Upload',
                                                'checkbox' => 'Checkbox',
                                                // 'repeater' => 'Repeater (Nested Form)', // Avoid deep nesting for now
                                            ])
                                            ->required(),
                                        TextInput::make('name')
                                            ->label('Field Name')
                                            ->required(),
                                        TextInput::make('label')
                                            ->label('Field Label')
                                            ->required(),

                                        // ... you could add rules here too if needed
                                    ])
                                    ->columns(3)
                                    ->columnSpanFull()
                                    ->defaultItems(1)
                                    ->minItems(1),

                                Textarea::make('rules')
                                    ->label('Validation Rules (one rule per line)')
                                    ->helperText('Enter Laravel validation rules, one per line (e.g., required, string, max:255).')
                                    ->columnSpanFull()
                                    ->required(),
                                Toggle::make('required_frontend')
                                    ->label('Required (Frontend)')
                                    ->helperText('Mark this field as required in the frontend form validation.')
                                    ->default(false)
                                    ->inline(false),
                            ])
                            ->columnSpanFull()
                            ->columns(3)
                            ->defaultItems(0)
                            ->minItems(0)
                            ->collapsed(false),
                    ])->columnSpanFull(),
                // ----------- End Dynamic Form Fields Repeater -----------
                TextInput::make('price')
                    ->label('Harga Normal')
                    ->prefix('Rp ')
                    ->regex('/^(\d*\.?\d*)$/')
                    ->minValue(0)
                    ->formatStateUsing(fn($state) => '' . number_format($state, 0, '', ''))
                    ->required(),
                TextInput::make('discount')
                    ->label('Diskon')
                    ->prefix('Rp ')
                    ->regex('/^(\d*\.?\d*)$/')
                    ->minValue(0)
                    ->formatStateUsing(fn($state) => '' . number_format($state, 0, '', '')),
                Toggle::make('is_primary_package')->label('Paket Prioritas')->inline(false)->default(false)->required(),
                Toggle::make('is_active')->label('Aktif')->inline(false)->required(),
            ]);
    }
}
