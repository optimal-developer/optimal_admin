<x-filament::page>
    <div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-lg">
        <div class="w-full p-6 bg-white" id="invoiceContent">
            <!-- Company Header -->
            <div class="flex flex-col justify-between border-b pb-2 mb-6">
                <div class="flex items-center h-12">
                    <img src="{{ asset('favicon.png') }}" alt="Company Logo" class="h-16 w-auto mr-3 rounded-full">
                    <div>
                        <h1 class="text-lg font-bold text-fuchsia-800 mb-0">Optimal Untuk Negeri</h1>
                        <p class="text-xs mb-2">Kencana Tower Lt. Mezzanine, Jl. Raya Meruya Ilir No. 88 RT. 001 RW. 005,
                            Kel. Meruya Utara, Kec. Kembangan, Jakarta Barat, DKI Jakarta - 11620</p>
                        {{-- <p class="text-gray-600 text-xs">management@optimalbynfc.com</p> --}}
                    </div>
                </div>
            </div>

            <!-- Invoice Details -->
            <div class="flex justify-between items-start">
                <div class="flex flex-col gap-1">
                    <h2 class="font-semibold text-gray-700 mb-2">No. Transaksi</h2>
                    <p class="text-gray-600 text-sm font-bold"> {{ $record->transaction_code }}</p>
                    <p class="text-gray-600 text-sm">Tanggal Pesananan: {{ $record->created_at->format('d F Y') }}</p>
                    <p class="text-gray-600 text-sm">Due Date: {{ $record->created_at->addDays(7)->format('d F Y') }}
                    </p>
                </div>
                <div class="flex flex-col gap-1 text-right">
                    <h2 class="font-semibold text-gray-700 mb-2">Pemesan</h2>
                    <p class="text-gray-600 text-sm font-bold">{{ $record->full_name }}</p>
                    <p class="text-gray-600 text-sm">{{ $record->member->institution->name ?? 'N/A' }}</p>
                    <p class="text-gray-600 text-sm">{{ $record->member->major->major_name ?? 'N/A' }}</p>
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
                        <div class="w-1/2">ITEM</div>
                        <div class="w-1/6 text-center">ORDER/TYPE</div>
                        <div class="w-1/6 text-right">RATE</div>
                        <div class="w-1/6 text-right">AMOUNT</div>
                    </div>
                </div>
                <!-- Example Item -->
                <div class="flex justify-between items-center mb-2">
                    <div class="w-1/2 text-gray-800 text-xs" style="white-space: normal;">{{ $record->pack_name }}</div>
                    <div class="w-1/6 text-center text-gray-600 text-sm">1</div>
                    <div class="w-1/6 text-right text-gray-600 text-xs">Rp.
                        {{ number_format($record->amount, 0, ',', '.') }}</div>
                    <div class="w-1/6 text-right text-gray-800 text-xs">Rp.
                        {{ number_format($record->amount, 0, ',', '.') }}</div>
                </div>
                <!-- Add more items dynamically if needed -->
            </div>



            <!-- Summary -->
            <div class="flex justify-end mb-8">
                <div class="w-1/2">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600 text-xs">Subtotal</span>
                        <span class="text-gray-800 text-xs">Rp.
                            {{ number_format($record->amount, 0, ',', '.') }}</span>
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
            <div class="border-t-2 border-gray-200 border-dotted py-4">
                <div class="text-gray-600 text-xs mb-2">
                    <p>Optimal Untuk Negeri</p>
                    <p>Kencana Tower Lt. Mezzanine, Jl. Raya Meruya Ilir No. 88 RT. 001 RW. 005, Kel. Meruya Utara, Kec.
                        Kembangan, Jakarta Barat, DKI Jakarta - 11620</p>
                </div>
                <div class="text-gray-600 text-xs flex justify-between items-center">
                    <p class="font-bold">Invoice No: {{ $record->transaction_code }}</p>
                    <p class="font-bold">Invoice Date: {{ $record->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-filament::page>
