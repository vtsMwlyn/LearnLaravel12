<x-layout.main>
    <h1 class="text-xl font-bold">Product List</h1>

    @if(session()->has('success'))
        <p class="text-green-600 font-bold mt-4">{{ session('success') }}</p>
    @endif

    <div class="flex w-full justify-between items-center mt-10">
        <x-link href="{{ route('create-product') }}" class="bg-blue-600"><i class="bi bi-plus-lg"></i> Add Product</x-link>
        <form action="{{ route('index-product') }}" class="flex items-center gap-1">
            <x-input type="text" name="name" placeholder="Search by product name..." value="{{ request('name') }}" />
            <x-input type="text" name="variant" placeholder="Search by product variant..." value="{{ request('variant') }}" />
            <x-button class="bg-blue-600"><i class="bi bi-search"></i> Search</x-button>
        </form>
    </div>

    <table class="w-full mt-4">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Varian</th>
                <th>Kategori</th>
                <th>Produsen</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $p)
                <tr class="border-t-1 border-white">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->variant }}</td>
                    <td>
                        <ul class="list-disc list-inside">
                            @forelse ($p->categories as $c)
                                <li>{{ $c->name }}</li>
                            @empty
                                <p class="bg-red-400 text-white rounded-lg py-1 px-4 w-fit text-sm">Not set</p>
                            @endforelse
                        </ul>
                    </td>
                    <td>{{ $p->stock }}</td>
                    <td>{{ $p->manufacturer ? $p->manufacturer->name : 'N/A' }}</td>
                    <td>Rp {{ number_format($p->price, 2, ',', '.') }}</td>
                    <td>
                        <div class="w-full flex items-center gap-2">
                            <x-link href="{{ route('edit-product', $p->id) }}" class="bg-yellow-600">
                                <i class="bi bi-pencil-square"></i>
                            </x-link>
                            <form action="{{ route('destroy-product', $p->id) }}" method="post">
                                @method('delete')
                                @csrf

                                <x-button type="submit" onclick="return confirm('Yakin deck?');" class="bg-red-600">
                                    <i class="bi bi-trash3"></i>
                                </x-button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-t-1 border-white">
                    <td colspan="6">
                        <p class="text-center w-full">- No data found -</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layout.main>
