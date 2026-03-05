<div class="grid gap-4 md:grid-cols-2">
    <x-admin.form-input label="Placement" name="placement" :value="($banner ?? null)?->placement ?? ''" required />

    <div>
        <label for="subholding_id" class="mb-1 block text-sm font-medium text-slate-700">Subholding</label>
        <select id="subholding_id" name="subholding_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">- Global -</option>
            @foreach ($subholdings as $subholding)
                <option value="{{ $subholding->id }}" @selected(old('subholding_id', ($banner ?? null)?->subholding_id) == $subholding->id)>
                    {{ $subholding->name['id'] }}
                </option>
            @endforeach
        </select>
        @error('subholding_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <x-admin.form-input label="Title (ID)" name="title[id]" :value="($banner ?? null)?->title['id'] ?? ''" required />
    <x-admin.form-input label="Title (EN)" name="title[en]" :value="($banner ?? null)?->title['en'] ?? ''" required />
    <x-admin.form-input label="Subtitle (ID)" name="subtitle[id]" :value="($banner ?? null)?->subtitle['id'] ?? ''" />
    <x-admin.form-input label="Subtitle (EN)" name="subtitle[en]" :value="($banner ?? null)?->subtitle['en'] ?? ''" />

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Image</label>
        <input type="file" name="image" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" @if (! isset($banner)) required @endif>
        @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <x-admin.form-input label="Video URL" name="video_url" :value="($banner ?? null)?->video_url ?? ''" />
    <x-admin.form-input label="Link URL" name="link_url" :value="($banner ?? null)?->link_url ?? ''" />
    <x-admin.form-input label="Starts At" name="starts_at" type="datetime-local" :value="optional(($banner ?? null)?->starts_at)->format('Y-m-d\\TH:i') ?? ''" />
    <x-admin.form-input label="Ends At" name="ends_at" type="datetime-local" :value="optional(($banner ?? null)?->ends_at)->format('Y-m-d\\TH:i') ?? ''" />
    <x-admin.form-input label="Sort Order" name="sort_order" type="number" :value="($banner ?? null)?->sort_order ?? 0" />

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', ($banner ?? null)?->is_active ?? true))>
            Active
        </label>
    </div>
</div>

<div class="mt-6">
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
</div>
