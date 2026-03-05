<div class="grid gap-4 md:grid-cols-2">
    <x-admin.form-input label="Slug" name="slug" :value="($article ?? null)?->slug ?? ''" required />
    <div>
        <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
        <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', ($article ?? null)?->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <x-admin.form-input label="Title (ID)" name="title[id]" :value="($article ?? null)?->title['id'] ?? ''" required />
    <x-admin.form-input label="Title (EN)" name="title[en]" :value="($article ?? null)?->title['en'] ?? ''" required />
    <x-admin.form-input label="Excerpt (ID)" name="excerpt[id]" :value="($article ?? null)?->excerpt['id'] ?? ''" />
    <x-admin.form-input label="Excerpt (EN)" name="excerpt[en]" :value="($article ?? null)?->excerpt['en'] ?? ''" />

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Content (ID)</label>
        <textarea name="content[id]" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('content.id', ($article ?? null)?->content['id'] ?? '') }}</textarea>
        @error('content.id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Content (EN)</label>
        <textarea name="content[en]" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('content.en', ($article ?? null)?->content['en'] ?? '') }}</textarea>
        @error('content.en') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Thumbnail</label>
        <input type="file" name="thumbnail" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('thumbnail') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <x-admin.form-input label="Published At" name="published_at" type="datetime-local" :value="optional(($article ?? null)?->published_at)->format('Y-m-d\\TH:i') ?? ''" />

    <x-admin.form-input label="Meta Title (ID)" name="meta_title[id]" :value="($article ?? null)?->meta_title['id'] ?? ''" />
    <x-admin.form-input label="Meta Title (EN)" name="meta_title[en]" :value="($article ?? null)?->meta_title['en'] ?? ''" />
    <x-admin.form-input label="Meta Description (ID)" name="meta_description[id]" :value="($article ?? null)?->meta_description['id'] ?? ''" />
    <x-admin.form-input label="Meta Description (EN)" name="meta_description[en]" :value="($article ?? null)?->meta_description['en'] ?? ''" />
</div>

<div class="mt-6">
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
</div>
