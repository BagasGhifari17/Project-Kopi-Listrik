@extends('admin.layouts.app')

@section('title')
    {{ $modelName === 'login' ? 'Login Admin' : 'Manajemen ' . ucfirst($modelName) }}
@endsection

@section('content')

{{-- TAMPILAN LOGIN (KODE BARU) --}}
@if ($modelName === 'login')
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Login Admin Panel</h1>
            <p class="text-gray-500">Masukkan ID dan Password untuk melanjutkan.</p>
        </div>
        
        <div class="bg-white p-8 rounded-xl shadow-2xl border-t-4 border-[#EE2737]">
            
            <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="id" class="block text-sm font-medium text-gray-700">ID</label>
                    <input type="text" name="id" id="id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    @error('id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <button type="submit" class="btn-primary-admin w-full">
                    Login
                </button>
            </form>
        </div>
    </div>
@else
{{-- TAMPILAN CRUD DASHBOARD (KODE LAMA) --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg border-t-4 border-[#EE2737]">
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            {{ $item ? 'Edit ' . ucfirst($modelName) : 'Tambah ' . ucfirst($modelName) . ' Baru' }}
        </h2>

        <form action="{{ $item ? route('admin.' . $modelName . '.update', $item->id) : route('admin.' . $modelName . '.store') }}" method="POST" enctype="{{ $modelName === 'menu' ? 'multipart/form-data' : 'application/x-www-form-urlencoded' }}">
            @csrf
            @if ($item)
                @method('PUT') {{-- Untuk Update --}}
            @endif

            @switch($modelName)
                
                @case('menu')
                    <div class="mb-4">
                        <label for="product_name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                        <input type="text" name="product_name" id="product_name" value="{{ $item->product_name ?? old('product_name') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    </div>
                    
                    {{-- FIELD KATEGORI MENU --}}
                    <div class="mb-4">
                        <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category" id="category" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                            @php $selectedCategory = $item->category ?? old('category'); @endphp
                            <option value="" disabled {{ !$selectedCategory ? 'selected' : '' }}>-- Pilih Kategori --</option>
                            @foreach (['Kopi Hitam', 'Kopi Susu', 'Non Kopi', 'Teh'] as $category)
                                <option value="{{ $category }}" {{ $selectedCategory == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="price" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                        <input type="number" name="price" id="price" value="{{ $item->price ?? old('price') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    </div>
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea name="description" id="description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>{{ $item->description ?? old('description') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label for="photo" class="block text-sm font-medium text-gray-700">Foto Produk</label>
                        <input type="file" name="photo" id="photo" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        @if ($item && $item->photo_path)
                            <p class="text-xs text-gray-500 mt-1">Foto saat ini:</p>
                            <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto Lama" class="mt-1 h-20 w-20 object-cover rounded">
                        @endif
                    </div>
                    @break

                @case('lokasi')
                    {{-- FIELD KATEGORI LOKASI --}}
                    <div class="mb-4">
                        <label for="category" class="block text-sm font-medium text-gray-700">Kategori Wilayah</label>
                        <select name="category" id="category" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                            @php $selectedCategory = $item->category ?? old('category'); @endphp
                            <option value="" disabled {{ !$selectedCategory ? 'selected' : '' }}>-- Pilih Wilayah --</option>
                            @foreach (['Situbondo', 'Bondowoso'] as $category)
                                <option value="{{ $category }}" {{ $selectedCategory == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Agen</label>
                        <input type="text" name="name" id="name" value="{{ $item->name ?? old('name') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    </div>
                    <div class="mb-4">
                        <label for="whatsapp_number" class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ $item->whatsapp_number ?? old('whatsapp_number') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    </div>
                    <div class="mb-4">
                        <label for="address" class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                        <textarea name="address" id="address" rows="2" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>{{ $item->address ?? old('address') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label for="gmaps_link" class="block text-sm font-medium text-gray-700">Link Google Maps (URL)</label>
                        <input type="url" name="gmaps_link" id="gmaps_link" value="{{ $item->gmaps_link ?? old('gmaps_link') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    </div>
                    @break
                    
                @case('testimoni')
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Pengirim</label>
                        <input type="text" name="name" id="name" value="{{ $item->name ?? old('name') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    </div>
                    <div class="mb-4">
                        <label for="message" class="block text-sm font-medium text-gray-700">Pesan Testimoni</label>
                        <textarea name="message" id="message" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>{{ $item->message ?? old('message') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label for="rating" class="block text-sm font-medium text-gray-700">Rating (1-5)</label>
                        <input type="number" name="rating" id="rating" min="1" max="5" value="{{ $item->rating ?? old('rating', 5) }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#EE2737] focus:border-[#EE2737]" required>
                    </div>
                    @break

            @endswitch

            <button type="submit" class="btn-primary-admin w-full mt-4">
                {{ $item ? 'Update Data' : 'Simpan Data' }}
            </button>
            @if ($item)
                <a href="{{ route('admin.' . $modelName . '.index') }}" class="block w-full text-center mt-2 text-sm text-gray-600 hover:text-gray-900 transition duration-200">Batal Edit</a>
            @endif
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg border-t-4 border-[#EE2737] overflow-x-auto">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Daftar {{ ucfirst($modelName) }}</h2>
        
        <table class="min-w-full divide-y divide-gray-200 admin-table">
            <thead class="bg-gray-50">
                <tr>
                    @switch($modelName)
                        @case('menu')
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi Singkat</th>
                            @break
                        @case('lokasi')
                            <th>Wilayah</th>
                            <th>Nama Agen</th>
                            <th>Alamat</th>
                            <th>No. WA</th>
                            <th>Gmaps</th>
                            @break
                        @case('testimoni')
                            <th>Nama</th>
                            <th>Pesan</th>
                            <th>Rating</th>
                            @break
                    @endswitch
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($data as $item)
                    <tr>
                        @switch($modelName)
                            @case('menu')
                                <td>
                                    <img src="{{ $item->photo_path ? asset('storage/' . $item->photo_path) : 'https://placehold.co/50x50/eee/333?text=N/A' }}" 
                                        alt="Foto Produk" class="h-12 w-12 object-cover rounded-full border border-gray-200">
                                </td>
                                <td>{{ $item->product_name }}</td>
                                <td class="font-medium">{{ $item->category ?? 'N/A' }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ Str::limit($item->description, 30) }}</td>
                                @break
                            @case('lokasi')
                                <td class="font-medium">{{ $item->category ?? 'N/A' }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ Str::limit($item->address, 30) }}</td>
                                <td>{{ $item->whatsapp_number }}</td>
                                <td><a href="{{ $item->gmaps_link }}" target="_blank" class="text-blue-600 hover:text-[#EE2737] font-medium transition duration-200">Lihat</a></td>
                                @break
                            @case('testimoni')
                                <td>{{ $item->name }}</td>
                                <td>{{ Str::limit($item->message, 30) }}</td>
                                <td>
                                    <div class="flex items-center">
                                        @for ($i = 0; $i < $item->rating; $i++)
                                            <span class="text-yellow-500">★</span>
                                        @endfor
                                    </div>
                                </td>
                                @break
                        @endswitch
                        
                        <td>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.' . $modelName . '.edit', $item->id) }}" class="text-blue-600 hover:text-[#EE2737] transition duration-200 text-sm">Edit</a>
                                
                                <form action="{{ route('admin.' . $modelName . '.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-[#EE2737] transition duration-200 text-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-gray-500">Data {{ ucfirst($modelName) }} belum ada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>
@endif
@endsection