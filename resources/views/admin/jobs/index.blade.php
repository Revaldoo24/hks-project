<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800">Lowongan</h2>
            <a href="{{ route('admin.jobs.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Tambah</a>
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
                        <th class="px-4 py-3 text-left font-semibold">Title</th>
                        <th class="px-4 py-3 text-left font-semibold">Location</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Close At</th>
                        <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($jobs as $job)
                        <tr>
                            <td class="px-4 py-3">{{ $job->title['id'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $job->location }}</td>
                            <td class="px-4 py-3">{{ strtoupper($job->status) }}</td>
                            <td class="px-4 py-3">{{ optional($job->closes_at)->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.jobs.show', $job) }}" class="text-sm text-slate-700">Detail</a>
                                    <a href="{{ route('admin.jobs.edit', $job) }}" class="text-sm text-blue-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm text-rose-700" onclick="return confirm('Hapus lowongan?')">Hapus</button>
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

            <div class="mt-6">{{ $jobs->links() }}</div>
        </div>
    </div>
</x-app-layout>
