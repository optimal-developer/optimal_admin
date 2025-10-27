<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        $publishers = \App\Models\BookPublisher::all();
        $isbnTypes = \App\Models\IsbnType::all();
        $isbnMedia = \App\Models\IsbnMedia::all();

        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                Section::make('Informasi Buku')->columnSpanFull()->schema([
                    // Hidden::make('library_id')
                    //     ->label('Jenis Pustaka')
                    //     ->options(\App\Models\LibraryType::all()->pluck('name', 'id'))
                    //     ->inline()
                    //     ->columnSpanFull()
                    //     ->required(),
                    Hidden::make('program_category')
                        ->default(auth('web')->user()->program_category)->required(),
                    Select::make('categories')
                        ->label('Kategori Buku')
                        ->placeholder('Pilih Kategori Buku')
                        ->multiple()
                        ->relationship('categories', 'category')
                        ->options(\App\Models\BookCategories::where('program_category', auth('web')->user()->program_category)->pluck('category', 'id'))
                        ->suffixAction(
                            Action::make('add_new_category')
                                ->label('Tambah Kategori Baru')
                                ->icon('heroicon-o-plus-circle')
                                ->modalHeading('Tambah Kategori Baru')
                                ->modalSubmitActionLabel('Tambah')
                                ->modalCancelActionLabel('Batal')
                                ->schema([
                                    Hidden::make('program_category')
                                        ->default(auth('web')->user()->program_category)->required(),
                                    TextInput::make('category')
                                        ->label('Kategori Baru')
                                        ->required(),
                                ])->action(function (array $data, $get, $set) {
                                    $newCategory = \App\Models\BookCategories::create([
                                        'slug' => Uuid::uuid4()->toString(),
                                        'category' => $data['category'],
                                        'description' => $data['category'],
                                        'created_by' => auth('web')->user()->id,
                                        'program_category' => $data['program_category'],
                                        'created_at' => now(),
                                    ]);
                                    $currentCategories = $get('categories');
                                    $currentCategories[] = $newCategory->id;
                                    $set('categories', $currentCategories);
                                })
                        )
                        // ->inline()
                        ->columnSpanFull()
                        ->required(),
                    TextArea::make('title')
                        ->label('Judul Buku')
                        ->columnSpanFull()
                        ->required(),
                    Repeater::make('book_authors')
                        ->columns(2)
                        ->columnSpanFull()
                        ->label('Penulis Buku')
                        ->table([
                            TableColumn::make('Peran Penulis'),
                            TableColumn::make('Nama Penulis'),
                        ])->schema([
                            Select::make('role_writter_id')
                                ->options(\App\Models\RoleWritter::where('program_category', auth('web')->user()->program_category)
                                    ->pluck('role', 'id'))
                                ->live()
                                ->label('Peran Penulis')
                                ->suffixAction(
                                    Action::make('add_new_role_writter')
                                        ->label('Tambah Peran Penulis Baru')
                                        ->icon('heroicon-o-plus-circle')
                                        ->modalHeading('Tambah Peran Penulis Baru')
                                        ->modalSubmitActionLabel('Tambah')
                                        ->modalCancelActionLabel('Batal')
                                        ->schema([
                                            TextInput::make('role')
                                                ->label('Peran Penulis Baru')
                                                ->required(),
                                        ])
                                        ->action(function (array $data, $get, $set) {
                                            $newWritter = \App\Models\RoleWritter::create([
                                                'role' => $data['role'],
                                                'description' => $data['role'],
                                                'created_by' => auth('web')->user()->id,
                                                'program_category' => auth('web')->user()->program_category,
                                                'created_at' => now(),
                                            ]);
                                            $set('role_writter_id', $newWritter->id);
                                        })
                                )
                                ->placeholder('Pilih Peran Penulis')
                                ->required(),
                            Select::make('user_writter_id')
                                ->label('Nama Penulis')
                                ->options(fn($get) => \App\Models\BookWritter::where('program_category', auth('web')->user()->program_category)->pluck('name', 'id'))
                                ->multiple()
                                ->placeholder('Pilih Nama Penulis')
                                ->searchable()
                                ->required()
                                ->suffixAction(
                                    Action::make('add_new_writter')
                                        ->label('Tambah Penulis Baru')
                                        ->icon('heroicon-o-plus-circle')
                                        ->modalHeading('Tambah Penulis Baru')
                                        ->modalSubmitActionLabel('Tambah')
                                        ->modalCancelActionLabel('Batal')
                                        ->schema([
                                            Hidden::make('program_category')
                                                ->default(auth('web')->user()->program_category)->required(),
                                            TextInput::make('name')
                                                ->label('Nama Penulis')
                                                ->required(),
                                        ])
                                        ->action(function (array $data, $get, $set) {
                                            $newWritter = \App\Models\BookWritter::create([
                                                'slug' => Uuid::uuid4()->toString(),
                                                'name' => $data['name'],
                                            ]);

                                            $currentSelection = $get('user_writter_id');
                                            if (! is_array($currentSelection)) {
                                                $currentSelection = [];
                                            }
                                            $currentSelection[] = $newWritter->id;
                                            $set('user_writter_id', $currentSelection);
                                        })
                                ),
                        ])
                        ->addActionLabel('Tambah Penulis')
                        ->reorderable(false)
                        ->required(),

                    // Hidden::make('page_length')
                    //     ->label('Jumlah Halaman')
                    //     ->placeholder('Jumlah Halaman')
                    //     ->suffix('halaman')
                    //     ->required(),
                    // Hidden::make('cover_size')
                    //     ->label('Tinggi Buku')
                    //     ->placeholder('Tinggi Buku (cm)')
                    //     ->suffix('cm')
                    //     ->required(),
                    // Hidden::make('edition')
                    //     ->label('Edisi Buku')
                    //     ->placeholder('Edisi Buku'),
                    // Hidden::make('series')->label('Seri Buku')
                    //     ->placeholder('Seri Buku'),
                    RichEditor::make('description')
                        ->required()
                        ->toolbarButtons([
                            ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                            ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                            ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                            ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                            ['undo', 'redo'],
                        ])
                        ->label('Deskripsi/Abstrak Buku')
                        ->formatStateUsing(function ($state) {
                            return $state ? html_entity_decode($state) : null;
                        })
                        ->columnSpanFull(),

                    TextInput::make('price')
                        ->minValue(0)
                        ->default(0)
                        ->minLength(3)
                        ->numeric()
                        ->label('Harga')
                        ->columnSpanFull(),

                    Select::make('status_id')->label('Status')
                        ->columnSpanFull()
                        ->live()
                        ->required()
                        ->options(\App\Models\BookStatus::all()->pluck('status', 'id'))
                        ->placeholder('Pilih Status'),
                    TextInput::make('isbn')->label('ISBN')->placeholder('ISBN')
                        ->visible(fn($get) => $get('status_id') == 3)
                        ->columnSpanFull(),
                    Radio::make('is_active')
                        ->label('Aktif')
                        ->inline()
                        ->boolean()
                        ->required(),
                    Hidden::make('is_kdt')
                        ->label('Ya, prioritaskan pengajuan Katalog Dalam Terbitan (KDT) kami.')
                        ->helperText('Centang jika Anda membutuhkan Katalog Dalam Terbitan (KDT). kami akan menambahkan penjelasan tambahan ke dalam permohonan Anda.')
                        ->columnSpanFull(),

                ]),

                // Section::make('Informasi Penerbitan')
                //     ->columns(2)
                //     ->schema([
                //         Radio::make('isbn_type_id')
                //             ->label('Jenis Permohonan ISBN')
                //             ->inline()
                //             ->options($isbnTypes->pluck('name', 'id'))
                //             ->descriptions($isbnTypes->pluck('description', 'id'))
                //             ->extraAttributes(['style' => 'white-space: normal;'])
                //             ->extraFieldWrapperAttributes(['style' => 'white-space: normal;'])
                //             ->columnSpanFull()
                //             ->required(),
                //         Radio::make('isbn_media_id')
                //             ->label('Media Terbitan ISBN')
                //             ->options($isbnMedia->pluck('name', 'id'))
                //             ->descriptions($isbnMedia->pluck('description', 'id'))
                //             ->extraAttributes(['style' => 'white-space: normal;'])
                //             ->inline()
                //             ->columnSpanFull()
                //             ->required(),
                //         Radio::make('group_reading_id')
                //             ->label('Kelompok Pembaca')
                //             ->inline()
                //             ->options(\App\Models\GroupReading::all()->pluck('name', 'id'))
                //             ->columnSpanFull()
                //             ->required(),
                //         Radio::make('publisher_id')
                //             ->label('Distributor/Penerbit')
                //             ->inline()
                //             ->options($publishers->pluck('name', 'id'))
                //             ->columnSpanFull(),
                //         TextInput::make('isbn')->label('ISBN')->placeholder('ISBN')->columnSpanFull(),
                //         Select::make('estimation_release_month')
                //             ->label('Perkiraan Bulan Terbit')
                //             ->placeholder('Pilih Bulan Terbit')
                //             ->default(date('m'))
                //             ->options([
                //                 '1' => 'Januari',
                //                 '2' => 'Februari',
                //                 '3' => 'Maret',
                //                 '4' => 'April',
                //                 '5' => 'Mei',
                //                 '6' => 'Juni',
                //                 '7' => 'Juli',
                //                 '8' => 'Agustus',
                //                 '9' => 'September',
                //                 '10' => 'Oktober',
                //                 '11' => 'November',
                //                 '12' => 'Desember',
                //             ]),
                //         Select::make('estimation_release_year')
                //             ->label('Perkiraan Tahun Terbit')
                //             ->placeholder('Pilih Tahun Terbit')
                //             ->default(date('Y'))
                //             ->options([
                //                 '2022' => '2022',
                //                 '2023' => '2023',
                //                 '2024' => '2024',
                //                 '2025' => '2025',
                //                 '2026' => '2026',
                //                 '2027' => '2027',
                //                 '2028' => '2028',
                //                 '2029' => '2029',
                //                 '2030' => '2030',
                //                 '2031' => '2031',
                //                 '2032' => '2032',
                //                 '2033' => '2033',
                //                 '2034' => '2034',
                //             ]),

                //         Select::make('release_province')
                //             ->label('Provinsi Terbit')
                //             ->placeholder('Pilih Provinsi Terbit')
                //             ->searchable()
                //             ->default('31')
                //             ->columnSpanFull()
                //             ->options([
                //                 '11' => 'Aceh',
                //                 '12' => 'Sumatera Utara',
                //                 '13' => 'Sumatera Barat',
                //                 '14' => 'Riau',
                //                 '15' => 'Jambi',
                //                 '16' => 'Sumatera Selatan',
                //                 '17' => 'Bengkulu',
                //                 '18' => 'Lampung',
                //                 '19' => 'Kepulauan Bangka Belitung',
                //                 '21' => 'Kepulauan Riau',
                //                 '31' => 'DKI Jakarta',
                //                 '32' => 'Jawa Barat',
                //                 '33' => 'Jawa Tengah',
                //                 '34' => 'DI Yogyakarta',
                //                 '35' => 'Jawa Timur',
                //                 '36' => 'Banten',
                //                 '51' => 'Bali',
                //                 '52' => 'Nusa Tenggara Barat',
                //                 '53' => 'Nusa Tenggara Timur',
                //                 '61' => 'Kalimantan Barat',
                //                 '62' => 'Kalimantan Tengah',
                //                 '63' => 'Kalimantan Selatan',
                //                 '64' => 'Kalimantan Timur',
                //                 '65' => 'Kalimantan Utara',
                //                 '71' => 'Sulawesi Utara',
                //                 '72' => 'Sulawesi Tengah',
                //                 '73' => 'Sulawesi Selatan',
                //                 '74' => 'Sulawesi Tenggara',
                //                 '75' => 'Gorontalo',
                //                 '76' => 'Sulawesi Barat',
                //                 '81' => 'Maluku',
                //                 '82' => 'Maluku Utara',
                //                 '91' => 'Papua Barat',
                //                 '94' => 'Papua',
                //             ]),

                //         Select::make('release_city')
                //             ->label('Kota Terbit')
                //             ->placeholder('Pilih Kota Terbit')
                //             ->searchable()
                //             ->columnSpanFull()
                //             ->options([
                //                 '1101' => 'Kab. Simeulue',
                //                 '1102' => 'Kab. Aceh Singkil',
                //                 '1103' => 'Kab. Aceh Selatan',
                //                 '1104' => 'Kab. Aceh Tenggara',
                //                 '1105' => 'Kab. Aceh Timur',
                //                 '1106' => 'Kab. Aceh Tengah',
                //                 '1107' => 'Kab. Aceh Barat',
                //                 '1108' => 'Kab. Aceh Besar',
                //                 '1109' => 'Kab. Pidie',
                //                 '1110' => 'Kab. Bireuen',
                //                 '1111' => 'Kab. Aceh Utara',
                //                 '1112' => 'Kab. Aceh Barat Daya',
                //                 '1113' => 'Kab. Gayo Lues',
                //                 '1114' => 'Kab. Aceh Tamiang',
                //                 '1115' => 'Kab. Nagan Raya',
                //                 '1116' => 'Kab. Aceh Jaya',
                //                 '1117' => 'Kab. Bener Meriah',
                //                 '1118' => 'Kab. Pidie Jaya',
                //                 '1171' => 'Kota Banda Aceh',
                //                 '1172' => 'Kota Sabang',
                //                 '1174' => 'Kota Lhokseumawe',
                //                 '1175' => 'Kota Langsa',
                //                 '1176' => 'Kota Subulussalam',
                //                 '1201' => 'Kab. Nias',
                //                 '1202' => 'Kab. Mandailing Natal',
                //                 '1203' => 'Kab. Tapanuli Selatan',
                //                 '1204' => 'Kab. Tapanuli Tengah',
                //                 '1205' => 'Kab. Tapanuli Utara',
                //                 '1206' => 'Kab. Toba Samosir',
                //                 '1207' => 'Kab. Labuhan Batu',
                //                 '1208' => 'Kab. Asahan',
                //                 '1209' => 'Kab. Simalungun',
                //                 '1210' => 'Kab. Dairi',
                //                 '1211' => 'Kab. Karo',
                //                 '1212' => 'Kab. Deli Serdang',
                //                 '1213' => 'Kab. Langkat',
                //                 '1214' => 'Kab. Nias Selatan',
                //                 '1215' => 'Kab. Humbang Hasundutan',
                //                 '1216' => 'Kab. Pakpak Bharat',
                //                 '1217' => 'Kab. Samosir',
                //                 '1218' => 'Kab. Serdang Bedagai',
                //                 '1219' => 'Kab. Batu Bara',
                //                 '1220' => 'Kab. Padang Lawas Utara',
                //                 '1221' => 'Kab. Padang Lawas',
                //                 '1222' => 'Kab. Labuhan Batu Selatan',
                //                 '1223' => 'Kab. Labuhan Batu Utara',
                //                 '1224' => 'Kab. Nias Utara',
                //                 '1225' => 'Kab. Nias Barat',
                //                 '1271' => 'Kota Sibolga',
                //                 '1272' => 'Kota Tanjung Balai',
                //                 '1273' => 'Kota Pematang Siantar',
                //                 '1274' => 'Kota Tebing Tinggi',
                //                 '1275' => 'Kota Medan',
                //                 '1276' => 'Kota Binjai',
                //                 '1277' => 'Kota Padangsidimpuan',
                //                 '1278' => 'Kota Gunungsitoli',
                //                 '1301' => 'Kab. Kepulauan Mentawai',
                //                 '1302' => 'Kab. Pesisir Selatan',
                //                 '1303' => 'Kab. Solok',
                //                 '1304' => 'Kab. Sijunjung',
                //                 '1305' => 'Kab. Tanah Datar',
                //                 '1306' => 'Kab. Padang Pariaman',
                //                 '1307' => 'Kab. Agam',
                //                 '1308' => 'Kab. Lima Puluh Kota',
                //                 '1309' => 'Kab. Pasaman',
                //                 '1310' => 'Kab. Solok Selatan',
                //                 '1311' => 'Kab. Dharmasraya',
                //                 '1312' => 'Kab. Pasaman Barat',
                //                 '1371' => 'Kota Padang',
                //                 '1372' => 'Kota Solok',
                //                 '1373' => 'Kota Sawah Lunto',
                //                 '1374' => 'Kota Padang Panjang',
                //                 '1375' => 'Kota Bukittinggi',
                //                 '1376' => 'Kota Payakumbuh',
                //                 '1377' => 'Kota Pariaman',
                //                 '1401' => 'Kab. Kuantan Singingi',
                //                 '1402' => 'Kab. Indragiri Hulu',
                //                 '1403' => 'Kab. Indragiri Hilir',
                //                 '1404' => 'Kab. Pelalawan',
                //                 '1405' => 'Kab. S I A K',
                //                 '1406' => 'Kab. Kampar',
                //                 '1407' => 'Kab. Rokan Hulu',
                //                 '1408' => 'Kab. Bengkalis',
                //                 '1409' => 'Kab. Rokan Hilir',
                //                 '1410' => 'Kab. Kepulauan Meranti',
                //                 '1471' => 'Kota Pekanbaru',
                //                 '1473' => 'Kota D U M A I',
                //                 '1501' => 'Kab. Kerinci',
                //                 '1502' => 'Kab. Merangin',
                //                 '1503' => 'Kab. Sarolangun',
                //                 '1504' => 'Kab. Batang Hari',
                //                 '1505' => 'Kab. Muaro Jambi',
                //                 '1506' => 'Kab. Tanjung Jabung Timur',
                //                 '1507' => 'Kab. Tanjung Jabung Barat',
                //                 '1508' => 'Kab. Bungo',
                //                 '1509' => 'Kab. Tebo',
                //                 '1571' => 'Kota Jambi',
                //                 '1572' => 'Kota Sungai Penuh',
                //                 '1601' => 'Kab. Ogan Komering Ulu',
                //                 '1602' => 'Kab. Ogan Komering Ulu Selatan',
                //                 '1603' => 'Kab. Ogan Komering Ulu Timur',
                //                 '1604' => 'Kab. Ogan Komering Ulu Selatan',
                //                 '1605' => 'Kab. Ogan Komering Ulu Timur',
                //                 '1606' => 'Kab. Muara Enim',
                //                 '1607' => 'Kab. Lahat',
                //                 '1608' => 'Kab. Musi Banyuasin',
                //                 '1609' => 'Kab. Musi Rawas',
                //                 '1610' => 'Kab. Lahat',
                //                 '1611' => 'Kab. Musi Rawas Utara',
                //                 '1671' => 'Kota Palembang',
                //             ])
                //             ->required(),
                //         Checkbox::make('with_illustration')
                //             ->label('Ya, ada ilustrasi dalam terbitan.')
                //             ->columnSpanFull()
                //             ->extraAttributes(['style' => 'font-size: 11px;'])
                //             ->helperText('Centang jika terdapat ilustrasi dalam terbitan Anda.'),

                //     ]),


                Section::make('Kelengkapan Buku')
                    ->columnSpanFull()
                    ->schema([
                        // FileUpload::make('dummy')
                        //     ->label('Dummy Buku yang akan terbit')
                        //     ->disk('public')
                        //     ->directory('book-dummy')
                        //     ->visibility('public')
                        //     ->columnSpanFull()
                        //     ->maxSize(1024 * 10)
                        //     ->acceptedFileTypes(['application/pdf', 'application/epub+zip', 'application/mobipocket-ebook', 'application/x-mobipocket-ebook', 'videos/mp4', 'videos/mp3', 'videos/webm'])
                        //     ->uploadingMessage('Unggah Dummy Buku...'),
                        // FileUpload::make('attachment')
                        //     ->label('File Attachment')
                        //     ->columnSpanFull()
                        //     ->maxSize(1024 * 10)
                        //     ->disk('public')
                        //     ->directory('book-attachments')
                        //     ->visibility('public')
                        //     ->acceptedFileTypes(['application/pdf', 'application/x-pdf'])
                        //     ->uploadingMessage('Unggah File Attachment...')
                        //     ->required(),

                        FileUpload::make('cover')
                            ->label('Cover Buku')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg'])
                            ->maxSize(1024 * 10)
                            ->disk('public')
                            ->directory('book-covers')
                            ->visibility('public')
                            ->uploadingMessage('Unggah Cover Buku...')
                            ->aboveErrorMessage('File harus berekstensi .jpg, .jpeg, atau .png.')
                            ->columnSpanFull(),

                        // TextInput::make('public_url')->label('URL / Link publikasi buku')->columnSpanFull(),
                    ]),

            ]);
    }
}
