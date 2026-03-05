<div class="grid gap-4 md:grid-cols-2">
    <x-admin.form-input label="Slug" name="slug" :value="($product ?? null)?->slug ?? ''" required />
    <x-admin.form-input label="Category" name="category" :value="old('category', ($product ?? null)?->category ?? '')" />
    <x-admin.form-input label="Sort Order" name="sort_order" type="number" :value="($product ?? null)?->sort_order ?? 0" />
    <x-admin.form-input label="Price Label" name="price_label" :value="old('price_label', ($product ?? null)?->price_label ?? '')" />
    <x-admin.form-input label="Warranty Info" name="warranty_info" :value="old('warranty_info', ($product ?? null)?->warranty_info ?? '')" />
    <x-admin.form-input label="Name (ID)" name="name[id]" :value="($product ?? null)?->name['id'] ?? ''" required />
    <x-admin.form-input label="Name (EN)" name="name[en]" :value="($product ?? null)?->name['en'] ?? ''" required />
    <x-admin.form-input label="Summary (ID)" name="summary[id]" :value="($product ?? null)?->summary['id'] ?? ''" />
    <x-admin.form-input label="Summary (EN)" name="summary[en]" :value="($product ?? null)?->summary['en'] ?? ''" />

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Description (ID)</label>
        <textarea name="description[id]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('description.id', ($product ?? null)?->description['id'] ?? '') }}</textarea>
        @error('description.id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Description (EN)</label>
        <textarea name="description[en]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('description.en', ($product ?? null)?->description['en'] ?? '') }}</textarea>
        @error('description.en') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Feature Highlights (one per line)</label>
        <textarea name="feature_highlights" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('feature_highlights', isset($product) ? implode(PHP_EOL, $product->feature_highlights ?? []) : '') }}</textarea>
        @error('feature_highlights') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Technical Specs (one per line)</label>
        <textarea name="technical_specs" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('technical_specs', isset($product) ? implode(PHP_EOL, $product->technical_specs ?? []) : '') }}</textarea>
        @error('technical_specs') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium text-slate-700">Gallery Images Path (one per line, relative to /storage)</label>
        <textarea name="gallery_images" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('gallery_images', isset($product) ? implode(PHP_EOL, $product->gallery_images ?? []) : '') }}</textarea>
        @error('gallery_images') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Image</label>
        <input type="file" name="image" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <x-admin.form-input label="CTA URL" name="cta_url" :value="($product ?? null)?->cta_url ?? ''" />

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', ($product ?? null)?->is_featured ?? false))>
            Featured
        </label>
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', ($product ?? null)?->is_active ?? true))>
            Active
        </label>
    </div>
</div>

<div class="mt-6">
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
</div>
