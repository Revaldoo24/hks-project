<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Pelamar</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-5">
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Posisi</label>
                    <select name="job_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach ($jobs as $job)
                            <option value="{{ $job->id }}" @selected(request('job_id') == $job->id)>{{ $job->title['id'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Dari</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Sampai</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="flex items-end">
                    <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Filter</button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('admin.applicants.export', request()->query()) }}" class="w-full rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700">
                        Export XLSX
                    </a>
                </div>
            </form>

            <x-admin.table>
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">Posisi</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($applicants as $applicant)
                        <tr>
                            <td class="px-4 py-3">{{ $applicant->full_name }}</td>
                            <td class="px-4 py-3">{{ $applicant->email }}</td>
                            <td class="px-4 py-3">{{ $applicant->job?->title['id'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ optional($applicant->applied_at)->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.applicants.show', $applicant) }}" class="text-sm text-blue-700">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-5 text-center text-sm text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-admin.table>

            <div>{{ $applicants->links() }}</div>
        </div>
    </div>
</x-app-layout>
