<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800">Subholding</h2>
            <a href="{{ route('admin.subholdings.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Tambah</a>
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
                        <th class="px-4 py-3 text-left font-semibold">Products</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($subholdings as $subholding)
                        <tr>
                            <td class="px-4 py-3">{{ $subholding->name['id'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $subholding->slug }}</td>
                            <td class="px-4 py-3">{{ $subholding->products_count }}</td>
                            <td class="px-4 py-3">{{ $subholding->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.subholdings.products.index', $subholding) }}" class="text-sm text-indigo-700">Produk</a>
                                    <a href="{{ route('admin.subholdings.show', $subholding) }}" class="text-sm text-slate-700">Detail</a>
                                    <a href="{{ route('admin.subholdings.edit', $subholding) }}" class="text-sm text-blue-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.subholdings.destroy', $subholding) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm text-rose-700" onclick="return confirm('Hapus subholding?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-5 text-center text-sm text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-admin.table>

            <div class="mt-6">{{ $subholdings->links() }}</div>
        </div>
    </div>
</x-app-layout>
