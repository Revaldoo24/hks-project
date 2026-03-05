<div class="grid gap-4 md:grid-cols-2">
    <x-admin.form-input label="Slug" name="slug" :value="($job ?? null)?->slug ?? ''" required />
    <x-admin.form-input label="Location" name="location" :value="($job ?? null)?->location ?? ''" required />
    <x-admin.form-input label="Employment Type" name="employment_type" :value="($job ?? null)?->employment_type ?? ''" required />

    <div>
        <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
        <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach (['open' => 'Open', 'closed' => 'Closed'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', ($job ?? null)?->status ?? 'open') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <x-admin.form-input label="Title (ID)" name="title[id]" :value="($job ?? null)?->title['id'] ?? ''" required />
    <x-admin.form-input label="Title (EN)" name="title[en]" :value="($job ?? null)?->title['en'] ?? ''" required />

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Description (ID)</label>
        <textarea name="description[id]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('description.id', ($job ?? null)?->description['id'] ?? '') }}</textarea>
        @error('description.id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Description (EN)</label>
        <textarea name="description[en]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('description.en', ($job ?? null)?->description['en'] ?? '') }}</textarea>
        @error('description.en') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Requirements (ID)</label>
        <textarea name="requirements[id]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('requirements.id', ($job ?? null)?->requirements['id'] ?? '') }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Requirements (EN)</label>
        <textarea name="requirements[en]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('requirements.en', ($job ?? null)?->requirements['en'] ?? '') }}</textarea>
    </div>

    <x-admin.form-input label="Published At" name="published_at" type="datetime-local" :value="optional(($job ?? null)?->published_at)->format('Y-m-d\\TH:i') ?? ''" />
    <x-admin.form-input label="Closes At" name="closes_at" type="datetime-local" :value="optional(($job ?? null)?->closes_at)->format('Y-m-d\\TH:i') ?? ''" />
    <x-admin.form-input label="Meta Title (ID)" name="meta_title[id]" :value="($job ?? null)?->meta_title['id'] ?? ''" />
    <x-admin.form-input label="Meta Title (EN)" name="meta_title[en]" :value="($job ?? null)?->meta_title['en'] ?? ''" />
    <x-admin.form-input label="Meta Description (ID)" name="meta_description[id]" :value="($job ?? null)?->meta_description['id'] ?? ''" />
    <x-admin.form-input label="Meta Description (EN)" name="meta_description[en]" :value="($job ?? null)?->meta_description['en'] ?? ''" />
</div>

<div class="mt-6">
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
</div>
