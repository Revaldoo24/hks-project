<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Detail Pelamar</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Nama</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $applicant->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Email</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $applicant->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Telepon</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $applicant->phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Posisi</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $applicant->job?->title['id'] ?? '-' }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Cover Letter</dt>
                        <dd class="mt-1 whitespace-pre-line text-sm text-slate-900">{{ $applicant->cover_letter ?: '-' }}</dd>
                    </div>
                </dl>

                <a href="{{ route('admin.applicants.cv', $applicant) }}" class="mt-6 inline-flex rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                    Download CV
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
