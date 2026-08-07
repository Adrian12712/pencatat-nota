<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Tambah Nota
            </h2>
            <a href="{{ route('notes.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-150">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
            <div class="max-w-4xl mx-auto bg-white shadow rounded-xl p-8 px-4 sm:px-6 md:px-8">
            <form action="{{ route('notes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Pesan Error -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Grid Form 2 Kolom -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Kategori -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Kategori</label>
                        <select name="kategori" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option>Makanan</option>
                            <option>Belanja</option>
                            <option>Transportasi</option>
                            <option>Tagihan</option>
                            <option>Indotech</option>
                            <option>Indomaret</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <!-- Nama Toko -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Nama Toko</label>
                        <input type="text" name="nama_toko" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Subtotal -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Subtotal</label>
                        <input type="number" name="subtotal" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option>Tunai</option>
                            <option>QRIS</option>
                            <option>Debit</option>
                            <option>Kredit</option>
                            <option>Transfer</option>
                        </select>
                    </div>

                    <!-- Tanggal Nota -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Tanggal Nota</label>
                        <input type="date" name="tanggal_nota" value="{{ date('Y-m-d') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <!-- Foto Nota -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Foto Nota</label>
                        <input type="file" name="foto" accept="image/*" capture="environment" class="w-full text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>

                </div>

                <!-- Catatan (Full Width) -->
                <div class="mt-6">
                    <label class="block mb-2 font-semibold text-gray-700">Catatan</label>
                    <textarea name="catatan" rows="4" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>

                <!-- Area Tombol Aksi -->
                <div class="mt-12 flex justify-end gap-x-4">
                    <a href="{{ route('notes.index') }}" 
                       class="px-6 py-3 rounded-lg text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 focus:ring-4 focus:ring-gray-300 transition duration-150">
                    Batal
                    </a>

                    <button type="submit" 
                            class="inline-flex items-center gap-x-3 px-8 py-3 rounded-lg text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition duration-150">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        Simpan Nota
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>