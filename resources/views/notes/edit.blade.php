<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Edit Nota
            </h2>

            <a href="{{ route('notes.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-4xl mx-auto bg-white shadow rounded-xl p-8">

            <form action="{{ route('notes.update', $note->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-6">

                    <!-- Kategori -->
                    <div>
                        <label class="block mb-2 font-semibold">
                            Kategori
                        </label>

                        <select
                            name="kategori"
                            class="w-full rounded border-gray-300">

                            <option value="Makanan" {{ $note->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="Belanja" {{ $note->kategori == 'Belanja' ? 'selected' : '' }}>Belanja</option>
                            <option value="Transportasi" {{ $note->kategori == 'Transportasi' ? 'selected' : '' }}>Transportasi</option>
                            <option value="Tagihan" {{ $note->kategori == 'Tagihan' ? 'selected' : '' }}>Tagihan</option>
                            <option value="Kesehatan" {{ $note->kategori == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                            <option value="Pendidikan" {{ $note->kategori == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                            <option value="Lainnya" {{ $note->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>

                        </select>
                    </div>

                    <!-- Nama Toko -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Nama Toko
                        </label>

                        <input
                            type="text"
                            name="nama_toko"
                            value="{{ old('nama_toko', $note->nama_toko) }}"
                            class="w-full rounded border-gray-300">

                    </div>

                    <!-- Subtotal -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Subtotal
                        </label>

                        <input
                            type="number"
                            name="subtotal"
                            value="{{ old('subtotal', $note->subtotal) }}"
                            class="w-full rounded border-gray-300">

                    </div>

                    <!-- Pembayaran -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Metode Pembayaran
                        </label>

                        <select
                            name="metode_pembayaran"
                            class="w-full rounded border-gray-300">

                            <option value="Tunai" {{ $note->metode_pembayaran == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="QRIS" {{ $note->metode_pembayaran == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                            <option value="Debit" {{ $note->metode_pembayaran == 'Debit' ? 'selected' : '' }}>Debit</option>
                            <option value="Kredit" {{ $note->metode_pembayaran == 'Kredit' ? 'selected' : '' }}>Kredit</option>
                            <option value="Transfer" {{ $note->metode_pembayaran == 'Transfer' ? 'selected' : '' }}>Transfer</option>

                        </select>

                    </div>

                    <!-- Tanggal -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Tanggal Nota
                        </label>

                        <input
                            type="date"
                            name="tanggal_nota"
                            value="{{ old('tanggal_nota', $note->tanggal_nota) }}"
                            class="w-full rounded border-gray-300">

                    </div>

                    <!-- Foto -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Foto Nota
                        </label>

                        <input
                            type="file"
                            name="foto"
                            class="w-full">

                        @if($note->foto)
                            <img src="{{ asset('storage/'.$note->foto) }}"
                                 class="mt-3 w-32 rounded border">
                        @endif

                    </div>

                </div>

                <!-- Catatan -->
                <div class="mt-6">

                    <label class="block mb-2 font-semibold">
                        Catatan
                    </label>

                    <textarea
                        name="catatan"
                        rows="4"
                        class="w-full rounded border-gray-300">{{ old('catatan', $note->catatan) }}</textarea>

                </div>

                <div class="mt-8 flex gap-3">

                    <a href="{{ route('notes.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                        ← Kembali

                    </a>

                    <button
                        type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg">

                        💾 Update Nota

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>