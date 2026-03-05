<div class="grid gap-4 md:grid-cols-2">
    <x-admin.form-input label="Slug" name="slug" :value="($subholding ?? null)?->slug ?? ''" required />
    <x-admin.form-input label="Sort Order" name="sort_order" type="number" :value="($subholding ?? null)?->sort_order ?? 0" />
    <x-admin.form-input label="Name (ID)" name="name[id]" :value="($subholding ?? null)?->name['id'] ?? ''" required />
    <x-admin.form-input label="Name (EN)" name="name[en]" :value="($subholding ?? null)?->name['en'] ?? ''" required />
    <x-admin.form-input label="Tagline (ID)" name="tagline[id]" :value="($subholding ?? null)?->tagline['id'] ?? ''" />
    <x-admin.form-input label="Tagline (EN)" name="tagline[en]" :value="($subholding ?? null)?->tagline['en'] ?? ''" />

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Profile (ID)</label>
        <textarea name="profile[id]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('profile.id', ($subholding ?? null)?->profile['id'] ?? '') }}</textarea>
        @error('profile.id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Profile (EN)</label>
        <textarea name="profile[en]" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>{{ old('profile.en', ($subholding ?? null)?->profile['en'] ?? '') }}</textarea>
        @error('profile.en') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Banner</label>
        <input type="file" name="banner" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('banner') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <x-admin.form-input label="Promo Title (ID)" name="promo_title[id]" :value="($subholding ?? null)?->promo_title['id'] ?? ''" />
    <x-admin.form-input label="Promo Title (EN)" name="promo_title[en]" :value="($subholding ?? null)?->promo_title['en'] ?? ''" />
    <x-admin.form-input label="Promo Description (ID)" name="promo_description[id]" :value="($subholding ?? null)?->promo_description['id'] ?? ''" />
    <x-admin.form-input label="Promo Description (EN)" name="promo_description[en]" :value="($subholding ?? null)?->promo_description['en'] ?? ''" />

    <x-admin.form-input label="Shopee URL" name="shopee_url" :value="($subholding ?? null)?->shopee_url ?? ''" />
    <x-admin.form-input label="TikTok URL" name="tiktok_url" :value="($subholding ?? null)?->tiktok_url ?? ''" />
    <x-admin.form-input label="Instagram URL" name="instagram_url" :value="($subholding ?? null)?->instagram_url ?? ''" />
    <x-admin.form-input label="WhatsApp URL" name="whatsapp_url" :value="($subholding ?? null)?->whatsapp_url ?? ''" />
    <x-admin.form-input label="Support Email" name="support_email" :value="($subholding ?? null)?->support_email ?? ''" />
    <x-admin.form-input label="Support Phone" name="support_phone" :value="($subholding ?? null)?->support_phone ?? ''" />
    <x-admin.form-input label="Office Address" name="office_address" :value="($subholding ?? null)?->office_address ?? ''" />
    <x-admin.form-input label="Meta Title (ID)" name="meta_title[id]" :value="($subholding ?? null)?->meta_title['id'] ?? ''" />
    <x-admin.form-input label="Meta Title (EN)" name="meta_title[en]" :value="($subholding ?? null)?->meta_title['en'] ?? ''" />
    <x-admin.form-input label="Meta Description (ID)" name="meta_description[id]" :value="($subholding ?? null)?->meta_description['id'] ?? ''" />
    <x-admin.form-input label="Meta Description (EN)" name="meta_description[en]" :value="($subholding ?? null)?->meta_description['en'] ?? ''" />

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', ($subholding ?? null)?->is_active ?? true))>
            Active
        </label>
    </div>
</div>

<div class="mt-6">
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
</div>
