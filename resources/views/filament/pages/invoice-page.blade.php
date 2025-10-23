<x-filament::page>
    <div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-lg">
        <!-- Company Header -->
        <div class="flex flex-col justify-between border-b pb-2 mb-6">
            <div class="flex items-center h-12">
                <img src="{{ asset('favicon.png') }}" alt="Company Logo" class="h-12 w-auto mr-3 rounded-full">
                <div>
                    <h1 class="text-lg font-bold text-fuchsia-800 mb-0">Optimal Untuk Negeri</h1>
                    <p class="text-gray-600 text-xs">management@optimalbynfc.com</p>
                </div>
            </div>
            <p class="text-xs mt-2">Kencana Tower Lt. Mezzanine, Jl. Raya Meruya Ilir No. 88 RT. 001 RW. 005, Kel. Meruya
                Utara, Kec. Kembangan, Jakarta Barat, DKI Jakarta - 11620</p>
        </div>

        <!-- Invoice Details -->
        <div class="flex justify-between items-start mb-8">
            <div class="flex flex-col gap-1">
                <h2 class="font-semibold text-gray-700 mb-2">No. Transaksi</h2>
                <p class="text-gray-600 text-sm font-bold"> {{ $record->transaction_code }}</p>
                <p class="text-gray-600 text-sm">Tanggal Pesananan: {{ $record->created_at }}</p>
                <p class="text-gray-600 text-sm">Due Date: {{ $record->created_at }}</p>
            </div>
            <div class="flex flex-col gap-1 text-right">
                <h2 class="font-semibold text-gray-700 mb-2">Billed to</h2>
                <p class="text-gray-600 text-sm font-bold">{{ $record->full_name }}</p>
                <p class="text-gray-600 text-sm">{{ $record->member->institution->name ?? 'N/A' }}</p>
                <p class="text-gray-600 text-sm">{{ $record->member->major->major_name ?? 'N/A' }}</p>
            </div>
        </div>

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
                <div class="w-full text-gray-800 text-sm font-bold" style="white-space: normal;">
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
                <div class="w-1/6 text-right text-gray-600 text-xs">Rp.
                    {{ number_format($record->amount, 0, ',', '.') }}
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
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600 text-xs">Discount</span>
                    <span class="text-green-600 text-xs">Add</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600 text-xs">Tax</span>
                    <span class="text-green-600 text-xs">Add</span>
                </div>
                <div class="flex justify-between font-bold text-lg text-gray-800 border-t pt-2 mt-2">
                    <span>Total</span>
                    <span>Rp. {{ number_format($record->amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-gray-500 text-sm">
            Thank you for your business.
        </div>
    </div>
</x-filament::page>
