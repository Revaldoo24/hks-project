<div class="grid gap-4 md:grid-cols-2">
    <x-admin.form-input label="Campaign Name" name="campaign_name" :value="$cta->campaign_name ?? ''" required />
    <x-admin.form-input label="Page Key" name="page_key" :value="$cta->page_key ?? ''" required />

    <div>
        <label for="subholding_id" class="mb-1 block text-sm font-medium text-slate-700">Subholding</label>
        <select id="subholding_id" name="subholding_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">- Global -</option>
            @foreach ($subholdings as $subholding)
                <option value="{{ $subholding->id }}" @selected(old('subholding_id', $cta->subholding_id ?? null) == $subholding->id)>
                    {{ $subholding->name['id'] }}
                </option>
            @endforeach
        </select>
        @error('subholding_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <x-admin.form-input label="Destination URL" name="destination_url" :value="$cta->destination_url ?? ''" required />
    <x-admin.form-input label="Title (ID)" name="title[id]" :value="$cta->title['id'] ?? ''" />
    <x-admin.form-input label="Title (EN)" name="title[en]" :value="$cta->title['en'] ?? ''" />
    <x-admin.form-input label="Button Text (ID)" name="button_text[id]" :value="$cta->button_text['id'] ?? ''" required />
    <x-admin.form-input label="Button Text (EN)" name="button_text[en]" :value="$cta->button_text['en'] ?? ''" required />
    <x-admin.form-input label="Sort Order" name="sort_order" type="number" :value="$cta->sort_order ?? 0" />

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $cta->is_active ?? true))>
            Active
        </label>
    </div>
</div>

<div class="mt-6">
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
</div>
