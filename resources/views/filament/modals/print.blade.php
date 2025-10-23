<div class="w-full bg-white p-6" id="printOrderDetail">
    <!-- Company Header -->
    <div class="flex flex-col justify-between border-b pb-2 mb-6">
        <div class="flex items-center h-12">
            <img src="{{ asset('favicon.png') }}" alt="Company Logo" class="h-16 w-auto mr-3 rounded-full">
            <div>
                <h1 class="text-lg font-bold text-fuchsia-800 mb-0">Optimal Untuk Negeri</h1>
                <p class="text-xs mb-2">Kencana Tower Lt. Mezzanine, Jl. Raya Meruya Ilir No. 88 RT. 001 RW. 005, Kel.
                    Meruya Utara, <br />Kec. Kembangan, Jakarta Barat, DKI Jakarta - 11620</p>
                {{-- <p class="text-gray-600 text-xs">management@optimalbynfc.com</p> --}}
            </div>
        </div>

    </div>

    <!-- Invoice Details -->
    <div class="flex justify-between items-start mb-8">
        <div class="flex flex-col gap-1">
            <p class="text-gray-600 text-sm font-bold"> {{ $record->transaction_code }}</p>
            <p class="text-gray-600 text-xs">Tanggal Pesananan: {{ $record->created_at->format('d F Y') }}</p>
            @if ($record->status_id == 1 || $record->status_id == 8)
                <p class="text-gray-600 text-xs">Estimasi Pengiriman:
                    {{ $record->created_at->addDays(7)->format('d F Y') }}</p>
            @endif
        </div>
        <div class="flex flex-col gap-1 text-right">
            <p class="text-gray-600 text-sm font-bold">{{ $record->full_name }}</p>
            <p class="text-gray-600 text-xs">{{ $record->member->institution->name ?? '0' }}</p>
            <p class="text-gray-600 text-xs">{{ $record->member->major->major_name ?? '0' }}</p>
        </div>
    </div>
    @if ($record->transactionable->address)
        <h2 class="font-semibold text-gray-700 mt-2">Alamat Pengiriman</h2>
        <p class="text-gray-600 text-sm mb-8">{{ $record->transactionable->address }}</p>
    @endif
    <!-- Item Details -->
    <div class="mb-8">
        <h2 class=" font-semibold text-gray-700 mb-4">Item Details</h2>
        <div class="border-t border-b py-2 mb-4">
            <div class="flex justify-between text-sm text-gray-700">
                <div class="w-1/2">Paket</div>
                <div class="w-1/6 text-right">Harga</div>
            </div>
        </div>
        <!-- Example Item -->
        <div class="flex justify-between items-center mb-2">
            <div class="w-1/2 text-gray-800 text-sm font-bold" style="white-space: normal;">
                <b>{{ $record->pack_name }}</b><br />
                @if ($record->isbn_program_id == 1)
                    <br />
                    <div class="w-full text-gray-800 text-sm font-normal" style="white-space: normal;">
                        {{ ucwords(strtolower($record->transactionable->book_title ?? '')) }}
                    </div>
                @elseif ($record->isbn_program_id == 5)
                    <br />
                    <div class="w-full text-gray-800 text-sm font-normal" style="white-space: normal;">
                        {{ ucwords(strtolower($record->transactionable->title ?? '')) }}
                    </div>
                @else
                    <br />
                    <div class="w-full text-gray-800 text-sm font-normal mb-4" style="white-space: normal;">
                        {{ ucwords(strtolower($record->transactionable->book_title->title ?? '')) }}<br />
                        {{ ucwords(strtolower($record->transactionable->topic->topic_name ?? '')) }}
                    </div>
                @endif

                @if ($record->isbn_program_id == 5)
                    @php
                        $listAuthor = [];
                        $author = App\Models\IsbnProgramAuthor::where(
                            'isbn_program_monograf_books_id',
                            $record->transactionable_id,
                        )->get();
                        $author->map(function ($item, $key) use (&$listAuthor) {
                            $listAuthor[] = $item->author_name;
                        });

                        $authorHtml = implode(', ', $listAuthor);
                    @endphp
                    <br /><span class="text-gray-600 text-xs font-normal">{{ $authorHtml ?? $listAuthor }}</span>
                @else
                    <span class="text-gray-600 text-xs font-normal">{{ $record->full_name ?? '' }}</span>
                @endif
            </div>
            <div class="w-1/6 text-right text-gray-600 text-xs">Rp. {{ number_format($record->amount, 0, ',', '.') }}
            </div>
        </div>
        <!-- Add more items dynamically if needed -->
    </div>

    <!-- Summary -->
    <div class="flex justify-end mb-8">
        <div class="w-1/2">
            <div class="flex justify-between mb-2">
                <span class="text-gray-600 text-xs">Subtotal</span>
                <span class="text-gray-800 text-xs">Rp. {{ number_format($record->amount, 0, ',', '.') }}</span>
            </div>
            @if ($record->discount > 0)
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600 text-xs">Diskon</span>
                    <span class="text-green-600 text-xs">Rp. {{ number_format($record->discount, 0, ',', '.') }}</span>
                </div>
            @endif
            @if ($record->tax > 0)
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600 text-xs">Pajak</span>
                    <span class="text-green-600 text-xs">Rp. {{ number_format($record->tax, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between font-bold text-lg text-gray-800 border-t pt-2 mt-2">
                <span>Jumlah Bayar</span>
                <span>Rp.
                    {{ number_format($record->amount - $record->discount + $record->tax, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
