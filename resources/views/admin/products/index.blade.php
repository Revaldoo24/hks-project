<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800">Produk - {{ $subholding->name['id'] }}</h2>
            <a href="{{ route('admin.subholdings.products.create', $subholding) }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Tambah Produk</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif

            <x-admin.table>
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Slug</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-3">{{ $product->name['id'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $product->slug }}</td>
                            <td class="px-4 py-3">{{ $product->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.subholdings.products.edit', [$subholding, $product]) }}" class="text-sm text-blue-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.subholdings.products.destroy', [$subholding, $product]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm text-rose-700" onclick="return confirm('Hapus produk?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-5 text-center text-sm text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-admin.table>

            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
