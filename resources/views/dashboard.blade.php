<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4">

        <!-- Card Statistik -->
        <div class="grid md:grid-cols-2 gap-6">

            <!-- Total Pengeluaran -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-gray-500 text-lg">
                            Total Pengeluaran
                        </p>

                        <h1 class="text-4xl font-bold text-gray-900 mt-2">
                            Rp {{ number_format($totalPengeluaran,0,',','.') }}
                        </h1>
                    </div>

                    <div class="bg-red-100 p-4 rounded-full text-4xl">
                        💸
                    </div>

                </div>

            </div>

            <!-- Jumlah Nota -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-gray-500 text-lg">
                            Jumlah Catatan
                        </p>

                        <h1 class="text-4xl font-bold text-gray-900 mt-2">
                            {{ $jumlahNota }}
                        </h1>
                    </div>

                    <div class="bg-blue-100 p-4 rounded-full text-4xl">
                        🧾
                    </div>

                </div>

            </div>

        </div>

        <!-- Nota Terbaru -->
        <div class="bg-white rounded-2xl shadow-lg mt-8 overflow-hidden">

            <div class="flex justify-between items-center px-6 py-5 border-b">

                <h2 class="text-2xl font-bold text-gray-800">
                    Nota Terbaru
                </h2>

                <div class="flex gap-3">

                    <a href="{{ route('notes.index') }}"
                       class="bg-gray-700 hover:bg-gray-800 text-black px-5 py-3 rounded-lg font-semibold">
                        📄 Lihat Semua Nota
                    </a>

                    <a href="{{ route('notes.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-black px-5 py-3 rounded-lg font-semibold">
                        + Tambah Nota
                    </a>

                </div>

            </div>

            <table class="w-full table-fixed">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="w-1/3 px-6 py-4 text-left">
                            Kategori
                        </th>

                        <th class="w-1/3 px-6 py-4 text-center">
                            Subtotal
                        </th>

                        <th class="w-1/3 px-6 py-4 text-center">
                            Tanggal
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($notes as $note)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ $note->kategori }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            Rp {{ number_format($note->subtotal,0,',','.') }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            {{ \Carbon\Carbon::parse($note->tanggal_nota)->format('d M Y') }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="text-center py-10 text-gray-500">
                            Belum ada nota.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>