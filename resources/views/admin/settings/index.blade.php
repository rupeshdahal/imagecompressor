@extends('layouts.admin')

@section('title', 'Site Settings – CompresslyPro Admin')
@section('header-title', 'Site Settings')

@section('content')
<div x-data="settingsPage()" class="animate-slide-up space-y-6">

    @if(session('success'))
    <x-ui.alert variant="success" icon='<svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'>
        {{ session('success') }}
    </x-ui.alert>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Site Settings</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Manage all site-wide configurations, SEO, social links, image processing limits, mail, and advanced options.</p>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" x-on:click="saveSettings()" :disabled="saving"
                    class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-4 py-2.5 rounded-lg shadow-lg shadow-brand-500/25 transition-all text-sm active:scale-[0.98] disabled:opacity-50">
                <svg x-show="!saving" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <svg x-show="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span x-text="saving ? 'Saving...' : 'Save All Settings'"></span>
            </button>
        </div>
    </div>

    {{-- Main Layout: Tab Sidebar + Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Tab Sidebar --}}
        <div class="lg:col-span-1">
            <x-ui.card class="p-3 space-y-1 lg:sticky lg:top-20">
                @php $first = true; @endphp
                @foreach($groupLabels as $groupKey => $groupLabel)
                <button type="button" x-on:click="activeTab = '{{ $groupKey }}'"
                        :class="activeTab === '{{ $groupKey }}' ? 'bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 font-bold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all text-sm text-left">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $groupIcons[$groupKey] ?? '' }}"/></svg>
                    <span>{{ $groupLabel }}</span>
                    @if(isset($settings[$groupKey]))
                        <span class="ml-auto text-[10px] font-mono px-1.5 py-0.5 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400">{{ $settings[$groupKey]->count() }}</span>
                    @endif
                </button>
                @endforeach
            </x-ui.card>
        </div>

        {{-- Tab Content --}}
        <div class="lg:col-span-3">
            <form x-on:submit.prevent="saveSettings()" id="settingsForm">
                @csrf
                @method('PUT')

                @foreach($groupLabels as $groupKey => $groupLabel)
                <div x-show="activeTab === '{{ $groupKey }}'" x-cloak class="space-y-4">
                    <x-ui.card class="p-6 space-y-5">
                        <div class="flex items-center gap-3 pb-3 border-b" style="border-color: rgb(var(--border));">
                            <div class="p-2 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $groupIcons[$groupKey] ?? '' }}"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-slate-100">{{ $groupLabel }}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Configure {{ strtolower($groupLabel) }} settings for your site.</p>
                            </div>
                        </div>

                        @if(isset($settings[$groupKey]))
                        @foreach($settings[$groupKey] as $setting)
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $setting->label }}</label>
                                @if($setting->is_encrypted)
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">Encrypted</span>
                                @endif
                            </div>

                            @if($setting->description)
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $setting->description }}</p>
                            @endif

                            @if($setting->field_type === 'text')
                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}"
                                   class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500">

                            @elseif($setting->field_type === 'password')
                            <input type="password" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}"
                                   placeholder="{{ $setting->value ? '•••••••• (leave blank to keep)' : 'Enter value...' }}"
                                   class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500">

                            @elseif($setting->field_type === 'textarea')
                            <textarea name="settings[{{ $setting->key }}]" rows="{{ $setting->key === 'robots_txt' ? 6 : 3 }}"
                                      class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500 {{ $setting->key === 'robots_txt' || $setting->key === 'custom_head_code' || $setting->key === 'custom_footer_code' ? 'font-mono' : '' }}">{{ $setting->value }}</textarea>

                            @elseif($setting->field_type === 'boolean')
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                                <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" {{ $setting->value === '1' ? 'checked' : '' }}
                                       class="w-5 h-5 rounded-lg border-slate-300 dark:border-slate-700 text-brand-600 focus:ring-brand-500">
                                <span class="text-sm text-slate-600 dark:text-slate-400">Enabled</span>
                            </label>

                            @elseif($setting->field_type === 'select')
                            <select name="settings[{{ $setting->key }}]"
                                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500">
                                @if($setting->field_options)
                                    @foreach($setting->field_options as $optValue => $optLabel)
                                    <option value="{{ $optValue }}" {{ $setting->value === (string) $optValue ? 'selected' : '' }}>{{ $optLabel }}</option>
                                    @endforeach
                                @endif
                            </select>

                            @elseif($setting->field_type === 'color')
                            <div class="flex items-center gap-3">
                                <input type="color" name="settings[{{ $setting->key }}]" value="{{ $setting->value ?? '#4f46e5' }}"
                                       class="w-12 h-10 rounded-lg border border-slate-200 dark:border-slate-800 cursor-pointer">
                                <input type="text" value="{{ $setting->value }}" x-on:input="$event.target.previousElementSibling.value = $event.target.value"
                                       class="flex-1 px-3 py-2 text-sm font-mono rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500">
                            </div>

                            @elseif($setting->field_type === 'image')
                            <div x-data="{ imageUrl: {{ json_encode($setting->value) }} }">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="settings[{{ $setting->key }}]" :value="imageUrl" x-model="imageUrl"
                                           placeholder="https://... or pick from media"
                                           class="flex-1 px-3 py-2 text-sm font-mono rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500">
                                    <button type="button"
                                            x-on:click="$dispatch('open-media-picker', { folder: 'site-settings', callback: (asset) => { imageUrl = asset.url; } })"
                                            class="px-3 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold shadow-sm hover:bg-brand-500 transition-colors flex items-center gap-1.5 whitespace-nowrap">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        Pick Media
                                    </button>
                                    <button type="button" x-show="imageUrl" x-on:click="imageUrl = ''"
                                            class="px-2.5 py-2 rounded-xl bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-bold hover:bg-red-100 dark:hover:bg-red-900/40 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <template x-if="imageUrl">
                                    <div class="mt-3 relative group inline-block">
                                        <img :src="imageUrl" alt="Preview" class="h-24 w-auto rounded-xl border border-slate-200 dark:border-slate-800 object-cover">
                                        <button type="button" x-on:click="imageUrl = ''"
                                                class="absolute top-1.5 right-1.5 p-1 rounded-lg bg-red-500/90 text-white opacity-0 group-hover:opacity-100 transition-all hover:bg-red-600"
                                                title="Remove image">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                            @endif
                        </div>
                        @endforeach
                        @endif

                        {{-- Special action for API tab --}}
                        @if($groupKey === 'api')
                        <div class="pt-4 border-t" style="border-color: rgb(var(--border));">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100">Regenerate API Slugs</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Generate new random URL segments for all obfuscated API endpoints.</p>
                                </div>
                                <button type="button" x-on:click="regenerateSlugs()" :disabled="regenerating"
                                        class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold transition-all disabled:opacity-50 flex items-center gap-2">
                                    <svg x-show="!regenerating" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <svg x-show="regenerating" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    <span x-text="regenerating ? 'Regenerating...' : 'Regenerate'"></span>
                                </button>
                            </div>
                        </div>
                        @endif

                    </x-ui.card>
                </div>
                @endforeach
            </form>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast" x-cloak x-transition
         class="fixed bottom-6 right-6 z-50 px-5 py-3 rounded-xl shadow-2xl text-sm font-bold"
         :class="toastType === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'"
         x-text="toastMessage"></div>

    {{-- Media Picker Component --}}
    <x-media-picker />

</div>

<script>
function settingsPage() {
    return {
        activeTab: 'general',
        saving: false,
        regenerating: false,
        toast: false,
        toastMessage: '',
        toastType: 'success',

        showToast(message, type = 'success') {
            this.toastMessage = message;
            this.toastType = type;
            this.toast = true;
            setTimeout(() => { this.toast = false; }, 3000);
        },

        async saveSettings() {
            this.saving = true;
            try {
                const form = document.getElementById('settingsForm');
                const formData = new FormData(form);
                const res = await fetch('{{ route('admin.settings.update') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });
                const json = await res.json();
                if (json.success) {
                    this.showToast('Settings saved successfully!', 'success');
                } else {
                    this.showToast(json.message || 'Failed to save settings.', 'error');
                }
            } catch (err) {
                this.showToast('Error: ' + err.message, 'error');
            } finally {
                this.saving = false;
            }
        },

        async regenerateSlugs() {
            if (!confirm('Regenerate all API slugs? This will change all endpoint URLs.')) return;
            this.regenerating = true;
            try {
                const res = await fetch('{{ route('admin.settings.slugs') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                });
                const json = await res.json();
                if (json.success) {
                    this.showToast('API slugs regenerated! Run php artisan config:cache to apply.', 'success');
                    setTimeout(() => window.location.reload(), 2000);
                } else {
                    this.showToast(json.message || 'Failed to regenerate slugs.', 'error');
                }
            } catch (err) {
                this.showToast('Error: ' + err.message, 'error');
            } finally {
                this.regenerating = false;
            }
        },
    }
}
</script>
@endsection
