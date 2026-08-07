<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Daftar Nota
                </h2>

                <p class="text-gray-500">
                    Semua data nota yang telah disimpan.
                </p>
            </div>

            <a href="{{ route('notes.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-black px-5 py-3 rounded-lg shadow">
                + Tambah Nota
            </a>
        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form Pencarian --}}
           <div class="bg-white rounded-xl shadow p-6 mb-6">

    <form action="{{ route('notes.index') }}" method="GET">

          <div class="grid md:grid-cols-4 gap-3">

<input
type="text"
name="search"
value="{{ request('search') }}"
placeholder="Cari nama toko..."
class="rounded-lg border-gray-300">

<select
name="bulan"
class="rounded-lg border-gray-300">

<option value="">Semua Bulan</option>

@for($i=1;$i<=12;$i++)

<option value="{{ $i }}"
{{ request('bulan')==$i ? 'selected' : '' }}>

{{ DateTime::createFromFormat('!m',$i)->format('F') }}

</option>

@endfor

</select>

<select
name="tahun"
class="rounded-lg border-gray-300">

<option value="">Semua Tahun</option>

@for($tahun=date('Y');$tahun>=2020;$tahun--)

<option value="{{ $tahun }}"
{{ request('tahun')==$tahun ? 'selected' : '' }}>

{{ $tahun }}

</option>

@endfor

</select>

<div class="flex gap-2">

<button
type="submit"
class="bg-blue-600 hover:bg-blue-700 text-black px-5 py-2 rounded-lg">

Filter

</button>

<a href="{{ route('notes.index') }}"
class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

Reset

</a>

</div>

</div>

</form>

</div>  
                    </div>

                </form>

            </div>

            {{-- Pesan Berhasil --}}
            @if(session('success'))

                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-5">

                    {{ session('success') }}

                </div>

            @endif

            <div class="bg-white rounded-xl shadow overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="p-4">Foto</th>
                            <th class="p-4 text-left">Nama Toko</th>
                            <th class="p-4 text-left">Kategori</th>
                            <th class="p-4 text-left">Subtotal</th>
                            <th class="p-4 text-left">Pembayaran</th>
                            <th class="p-4 text-left">Tanggal</th>
                            <th class="p-4 text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($notes as $note)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-3">

                                @if($note->foto)

                                    <img
                                        src="{{ asset('storage/'.$note->foto) }}"
                                        class="w-20 h-20 object-cover rounded-lg">

                                @else

                                    <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                        📷
                                    </div>

                                @endif

                            </td>

                            <td class="p-4">
                                {{ $note->nama_toko }}
                            </td>

                            <td class="p-4">
                                {{ $note->kategori }}
                            </td>

                            <td class="p-4">
                                Rp {{ number_format($note->subtotal,0,',','.') }}
                            </td>

                            <td class="p-4">
                                {{ $note->metode_pembayaran }}
                            </td>

                            <td class="p-4">
                                {{ \Carbon\Carbon::parse($note->tanggal_nota)->format('d M Y') }}
                            </td>

                            <td class="p-4">

                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('notes.edit', $note->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-4 py-2 rounded-lg shadow">

                                        ✏️ Edit

                                    </a>

                                    <form action="{{ route('notes.destroy', $note->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus nota ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg shadow">

                                            🗑️ Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center py-10 text-gray-500">

                                Belum ada nota yang disimpan.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-6">

                {{ $notes->links() }}

            </div>

        </div>

    </div>

</x-app-layout>