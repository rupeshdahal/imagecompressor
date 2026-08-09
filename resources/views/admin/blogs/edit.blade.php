@extends('layouts.admin')

@section('title', 'Edit Enterprise Article Studio – CompresslyPro Admin')
@section('header-title', 'Edit Enterprise Article Studio')

@push('styles')
<style>
    .tox-tinymce {
        border-radius: 0.75rem !important;
        border-color: #e2e8f0 !important;
    }
    .dark .tox-tinymce {
        border-color: #334155 !important;
        background-color: #0f172a !important;
    }
    .dark .tox .tox-toolbar,
    .dark .tox .tox-toolbar__overflow,
    .dark .tox .tox-toolbar__primary {
        background-color: #0f172a !important;
        border-color: #334155 !important;
    }
    .dark .tox .tox-menubar {
        background-color: #0f172a !important;
        border-color: #334155 !important;
    }
    .dark .tox .tox-statusbar {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #94a3b8 !important;
    }
</style>
@endpush

@section('content')
{{-- Embed initial post data cleanly as JSON --}}
<script id="post-studio-data" type="application/json">
    {!! json_encode([
        'postId'               => $post->id,
        'title'                => $post->title,
        'subtitle'             => $post->subtitle ?? '',
        'slug'                 => $post->slug,
        'category'             => $post->category ?? 'SEO & Ranking',
        'topics'               => $post->topics_array ?? [],
        'authorName'           => $post->author_name ?? 'Admin Team',
        'authorRole'           => $post->author_role ?? 'SEO Specialist',
        'authorAvatar'         => $post->author_avatar ?? '',
        'authorBio'            => $post->author_bio ?? '',
        'authorTwitter'        => $post->author_twitter ?? '',
        'authorLinkedin'       => $post->author_linkedin ?? '',
        'featuredImage'        => $post->featured_image ?? '',
        'featuredImageAlt'     => $post->featured_image_alt ?? '',
        'featuredImageCaption' => $post->featured_image_caption ?? '',
        'videoUrl'             => $post->video_url ?? '',
        'status'               => $post->status ?? ($post->is_published ? 'published' : 'draft'),
        'excerpt'              => $post->excerpt ?? '',
        'content'              => $post->content ?? '',
        'metaTitle'            => $post->meta_title ?? '',
        'metaDescription'      => $post->meta_description ?? '',
        'metaKeywords'         => $post->meta_keywords ?? '',
        'canonicalUrl'         => $post->canonical_url ?? '',
        'ogImage'              => $post->og_image ?? '',
        'robotsMeta'           => $post->robots_meta ?? 'index, follow',
        'schemaType'           => $post->schema_type ?? 'BlogPosting',
        'twitterCardType'      => $post->twitter_card_type ?? 'summary_large_image',
        'isFeatured'           => (bool) ($post->is_featured ?? false),
        'isPinned'             => (bool) ($post->is_pinned ?? false),
        'allowComments'        => (bool) ($post->allow_comments ?? true),
        'tableOfContents'      => (bool) ($post->table_of_contents ?? true),
        'autoSaveUrl'          => route('admin.blogs.autoSave'),
        'submitUrl'            => route('admin.blogs.update', $post->id),
        'csrfToken'            => csrf_token()
    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}
</script>

<div x-data="enterpriseStudio()" x-init="initStudio()" class="max-w-7xl mx-auto space-y-6">

    {{-- Toast Notification --}}
    <div x-show="toast.show" x-cloak x-transition
         class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3 rounded-2xl shadow-2xl border text-sm font-semibold backdrop-blur-xl"
         :class="toast.type === 'error' ? 'bg-red-900/90 text-red-100 border-red-700' : 'bg-emerald-900/90 text-emerald-100 border-emerald-700'">
        <svg x-show="toast.type === 'success'" class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span x-text="toast.message"></span>
    </div>

    {{-- Studio Top Bar --}}
    <x-ui.card class="p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.blogs.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline inline-flex items-center gap-1 mb-1">
                    &larr; Back to Articles List
                </a>
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100">Edit Article #{{ $post->id }}</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">TinyMCE 6 Editor with Media Picker Integration &amp; Table Builder.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-400 font-medium" x-text="lastSavedText"></span>
                <x-ui.button variant="outline" x-on:click="autoSave()" ::disabled="saving">
                    <svg x-show="saving" class="animate-spin h-3.5 w-3.5 text-brand-500 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>Auto-Save</span>
                </x-ui.button>
                <x-ui.button variant="brand" x-on:click="updateArticle()" ::disabled="saving">
                    Update Article
                </x-ui.button>
            </div>
        </div>
    </x-ui.card>

    {{-- Studio Segmented Navigation Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-slate-200 dark:border-slate-800 pb-3 text-xs font-bold">
        <button type="button" x-on:click="currentSection = 'editor'"
                :class="currentSection === 'editor' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-2">
            ✍️ Content &amp; Table Editor
        </button>
        <button type="button" x-on:click="currentSection = 'media'"
                :class="currentSection === 'media' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-2">
            🖼️ Cover Media &amp; Video
        </button>
        <button type="button" x-on:click="currentSection = 'author'"
                :class="currentSection === 'author' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-2">
            👤 Author &amp; Credentials
        </button>
        <button type="button" x-on:click="currentSection = 'seo'"
                :class="currentSection === 'seo' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-2">
            🔍 Advanced SEO &amp; Schema
        </button>
    </div>

    {{-- Main Studio Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left 2 Columns: Active Section Content --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- SECTION 1: Content & Visual Editor --}}
            <div x-show="currentSection === 'editor'" class="space-y-6">

                {{-- Title & Subtitle Card --}}
                <x-ui.card class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Article Title *</label>
                        <x-ui.input type="text" x-model="title" x-on:input="generateSlug()" class="text-base font-bold h-12" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Subtitle / Article Tagline</label>
                        <x-ui.input type="text" x-model="subtitle" placeholder="e.g. Step-by-step guide to reducing payload sizes without quality loss" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-slate-500">URL Slug</label>
                            <a href="/blog/{{ $post->slug }}" target="_blank" class="text-[11px] font-mono text-brand-600 dark:text-brand-400 hover:underline" x-text="`View Live &rarr; https://compresslypro.com/blog/${slug}`"></a>
                        </div>
                        <x-ui.input type="text" x-model="slug" class="font-mono text-xs" />
                    </div>
                </x-ui.card>

                {{-- Editor Mode Switcher & Content Area --}}
                <x-ui.card class="p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-800 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Editor Workspace</span>
                            <x-ui.badge variant="brand" x-text="`~${readingTime} min read`"></x-ui.badge>
                        </div>

                        {{-- Mode Selector Buttons --}}
                        <div class="flex items-center gap-2">
                            <button type="button" x-on:click="$dispatch('open-media-picker', { folder: 'blog-media', callback: insertMediaIntoEditor })"
                                    class="px-3 py-1.5 rounded-xl bg-brand-600 text-white text-xs font-bold shadow-md hover:bg-brand-500 transition-all flex items-center gap-1">
                                🖼️ Insert Media Asset
                            </button>

                            <div class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl text-xs font-semibold">
                                <button type="button" x-on:click="switchEditorMode('visual')"
                                        :class="editorMode === 'visual' ? 'bg-white dark:bg-slate-900 text-brand-600 dark:text-brand-400 shadow-sm' : 'text-slate-500'"
                                        class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                                    ✨ Visual WYSIWYG
                                </button>
                                <button type="button" x-on:click="switchEditorMode('table')"
                                        :class="editorMode === 'table' ? 'bg-white dark:bg-slate-900 text-purple-600 dark:text-purple-400 shadow-sm' : 'text-slate-500'"
                                        class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                                    📊 Table Builder
                                </button>
                                <button type="button" x-on:click="switchEditorMode('html')"
                                        :class="editorMode === 'html' ? 'bg-white dark:bg-slate-900 text-amber-600 dark:text-amber-400 shadow-sm' : 'text-slate-500'"
                                        class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                                    💻 Raw HTML Code
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Mode 1: TinyMCE Visual Editor --}}
                    <div x-show="editorMode === 'visual'" class="space-y-2">
                        <textarea id="tinymce-editor" class="w-full min-h-[450px]"></textarea>
                    </div>

                    {{-- Mode 2: Interactive Table Builder Tool --}}
                    <div x-show="editorMode === 'table'" class="space-y-5 p-5 bg-slate-50 dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <div>
                            <h4 class="text-sm font-extrabold text-slate-900 dark:text-slate-100">📊 Quick HTML Table Generator</h4>
                            <p class="text-xs text-slate-500">Design custom responsive tables and insert them into your article with one click.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1">Rows Count</label>
                                <x-ui.input type="number" min="1" max="20" x-model.number="tableBuilder.rows" class="h-10" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1">Columns Count</label>
                                <x-ui.input type="number" min="1" max="10" x-model.number="tableBuilder.cols" x-on:input="initTableHeaders()" class="h-10" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1">Table Visual Theme</label>
                                <x-ui.select x-model="tableBuilder.theme" class="h-10">
                                    <option value="modern">Modern Clean (Sleek)</option>
                                    <option value="zebra">Zebra Striped</option>
                                    <option value="bordered">Bordered Grid</option>
                                    <option value="dark">Dark Mode Glass</option>
                                </x-ui.select>
                            </div>
                        </div>

                        {{-- Column Headers Customizer --}}
                        <div class="space-y-2">
                            <label class="block text-xs font-semibold text-slate-500">Column Headers</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <template x-for="(col, index) in tableBuilder.cols" :key="index">
                                    <input type="text" x-model="tableBuilder.headers[index]"
                                           :placeholder="`Header ${index + 1}`"
                                           class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-brand-500">
                                </template>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pt-2 border-t border-slate-200 dark:border-slate-800">
                            <x-ui.button type="button" variant="brand" x-on:click="insertGeneratedTable()">
                                ➕ Insert Table Into Article
                            </x-ui.button>
                        </div>
                    </div>

                    {{-- Mode 3: Raw HTML Code View --}}
                    <div x-show="editorMode === 'html'" class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-mono text-slate-400">Direct HTML Source Editing</span>
                            <span class="text-[11px] text-slate-400">Edits sync with Visual Editor automatically</span>
                        </div>
                        <textarea x-model="content" x-on:input="syncFromHtml()" rows="18"
                                  class="w-full font-mono text-xs p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-950 text-emerald-400 focus:outline-none focus:ring-2 focus:ring-brand-500 leading-relaxed"></textarea>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-400 font-mono pt-2 border-t border-slate-100 dark:border-slate-800">
                        <span x-text="`${wordCount} words | ${characterCount} chars`"></span>
                        <span>HTML Clean Preservation Active</span>
                    </div>
                </x-ui.card>

                {{-- Excerpt Card --}}
                <x-ui.card class="p-6 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Article Summary / Excerpt</label>
                    <x-ui.textarea x-model="excerpt" rows="3" placeholder="Summary shown on article listing pages and social feeds..." />
                </x-ui.card>

            </div>

            {{-- SECTION 2: Media & Video Embed --}}
            <div x-show="currentSection === 'media'" x-cloak class="space-y-6">

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Featured Cover Image</h3>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Cover Image URL</label>
                        <div class="flex items-center gap-2">
                            <x-ui.input type="text" x-model="featuredImage" class="font-mono text-xs flex-1" />
                            <button type="button" x-on:click="$dispatch('open-media-picker', { folder: 'blog-media', callback: (asset) => { featuredImage = asset.url; featuredImageAlt = asset.alt_text || featuredImageAlt; } })"
                                    class="px-3 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold shadow-sm hover:bg-brand-500 transition-colors">
                                📷 Pick Media
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Cover Alt Text (SEO)</label>
                            <x-ui.input type="text" x-model="featuredImageAlt" placeholder="Descriptive image text..." />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Image Caption / Credit</label>
                            <x-ui.input type="text" x-model="featuredImageCaption" placeholder="Photo credit..." />
                        </div>
                    </div>

                    <template x-if="featuredImage">
                        <div class="relative rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-950 flex flex-col items-center justify-center">
                            <img :src="featuredImage" alt="Cover Preview" class="w-full max-h-72 object-cover">
                            <p class="text-[11px] text-slate-400 p-2 italic" x-text="featuredImageCaption || featuredImageAlt"></p>
                        </div>
                    </template>
                </x-ui.card>

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Video Embed URL</h3>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">YouTube / Vimeo Video URL</label>
                        <x-ui.input type="text" x-model="videoUrl" class="font-mono text-xs" />
                    </div>
                </x-ui.card>

            </div>

            {{-- SECTION 3: Author & Credentials --}}
            <div x-show="currentSection === 'author'" x-cloak class="space-y-6">

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Author Profile Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Author Name *</label>
                            <x-ui.input type="text" x-model="authorName" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Author Role *</label>
                            <x-ui.select x-model="authorRole">
                                <option value="SEO Specialist">SEO Specialist</option>
                                <option value="Senior Editor">Senior Editor</option>
                                <option value="Technical Lead">Technical Lead</option>
                                <option value="Guest Writer">Guest Writer</option>
                            </x-ui.select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Author Avatar Image URL</label>
                        <div class="flex items-center gap-2">
                            <x-ui.input type="text" x-model="authorAvatar" class="font-mono text-xs flex-1" />
                            <button type="button" x-on:click="$dispatch('open-media-picker', { folder: 'blog-media', callback: (asset) => { authorAvatar = asset.url; } })"
                                    class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                📷 Pick Avatar
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Author Bio</label>
                        <x-ui.textarea x-model="authorBio" rows="3" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Twitter / X Handle</label>
                            <x-ui.input type="text" x-model="authorTwitter" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">LinkedIn Profile URL</label>
                            <x-ui.input type="text" x-model="authorLinkedin" />
                        </div>
                    </div>
                </x-ui.card>

            </div>

            {{-- SECTION 4: Advanced SEO & Schema --}}
            <div x-show="currentSection === 'seo'" x-cloak class="space-y-6">

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Search Engine Metadata &amp; Schema</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">SEO Title Override (meta_title)</label>
                            <x-ui.input type="text" x-model="metaTitle" />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">SEO Keywords (comma separated)</label>
                            <x-ui.input type="text" x-model="metaKeywords" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Canonical URL</label>
                            <x-ui.input type="text" x-model="canonicalUrl" class="font-mono text-xs" />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Robots Directives</label>
                            <x-ui.select x-model="robotsMeta">
                                <option value="index, follow">index, follow (Default)</option>
                                <option value="noindex, follow">noindex, follow</option>
                                <option value="noindex, nofollow">noindex, nofollow</option>
                            </x-ui.select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Schema Type</label>
                            <x-ui.select x-model="schemaType">
                                <option value="BlogPosting">BlogPosting</option>
                                <option value="TechArticle">TechArticle</option>
                                <option value="HowTo">HowTo</option>
                                <option value="NewsArticle">NewsArticle</option>
                            </x-ui.select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Social OpenGraph Image URL (og_image)</label>
                        <div class="flex items-center gap-2">
                            <x-ui.input type="text" x-model="ogImage" class="font-mono text-xs flex-1" />
                            <button type="button" x-on:click="$dispatch('open-media-picker', { callback: (asset) => { ogImage = asset.url; } })"
                                    class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                📷 Pick OG
                            </button>
                        </div>
                    </div>
                </x-ui.card>

            </div>

        </div>

        {{-- Right 1 Column: Studio Control Panel --}}
        <div class="space-y-6">

            {{-- Publish & Flags Card --}}
            <x-ui.card class="p-6 space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <span>Publish Settings</span>
                    <span class="w-2.5 h-2.5 rounded-full" :class="status === 'published' ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                </h3>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2">Status</label>
                    <div class="grid grid-cols-3 gap-2 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl text-xs font-bold">
                        <button type="button" x-on:click="status = 'published'" :class="status === 'published' ? 'bg-white dark:bg-slate-900 text-emerald-600 dark:text-emerald-400 shadow-sm' : 'text-slate-500'" class="py-2 rounded-lg transition-all text-center">Published</button>
                        <button type="button" x-on:click="status = 'draft'" :class="status === 'draft' ? 'bg-white dark:bg-slate-900 text-amber-600 dark:text-amber-400 shadow-sm' : 'text-slate-500'" class="py-2 rounded-lg transition-all text-center">Draft</button>
                        <button type="button" x-on:click="status = 'scheduled'" :class="status === 'scheduled' ? 'bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm' : 'text-slate-500'" class="py-2 rounded-lg transition-all text-center">Schedule</button>
                    </div>
                </div>

                {{-- Toggles --}}
                <div class="space-y-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs font-semibold">
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700 dark:text-slate-300">⭐ Featured Star Article</span>
                        <input type="checkbox" x-model="isFeatured" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700 dark:text-slate-300">📌 Pin to Top of Blog List</span>
                        <input type="checkbox" x-model="isPinned" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700 dark:text-slate-300">📑 Auto Table of Contents</span>
                        <input type="checkbox" x-model="tableOfContents" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500">
                    </label>
                </div>
            </x-ui.card>

            {{-- Taxonomy Card: Dynamic Categories & Topics --}}
            <x-ui.card class="p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100">Taxonomy &amp; Topics</h3>
                    <a href="{{ route('admin.categories.index') }}" target="_blank" class="text-[10px] text-brand-600 dark:text-brand-400 hover:underline">Manage CRUD &rarr;</a>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2">Primary Category</label>
                    <x-ui.select x-model="category">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2">Select Topic Tags</label>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($topics as $top)
                        <button type="button" x-on:click="toggleTag('{{ $top->name }}')"
                                :class="topics.includes('{{ $top->name }}') ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                                class="px-2.5 py-1 rounded-full text-xs font-semibold transition-all">
                            <span>#{{ $top->name }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>
            </x-ui.card>

            {{-- Live Google SERP Preview Card --}}
            <x-ui.card class="p-6 space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <span>Google SERP Preview</span>
                    <x-ui.badge variant="brand">Live</x-ui.badge>
                </h3>

                <div class="p-4 bg-slate-50 dark:bg-slate-950 rounded-xl border border-slate-200 dark:border-slate-800 space-y-1">
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 font-mono truncate">https://compresslypro.com &rsaquo; blog &rsaquo; <span x-text="slug || 'url-slug'"></span></p>
                    <h4 class="text-sm font-semibold text-blue-700 dark:text-blue-400 hover:underline leading-snug cursor-pointer" x-text="metaTitle || title || 'Your Article Title Search Preview'"></h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed" x-text="metaDescription || excerpt || 'Enter meta description tag to preview how Google displays article snippet...'"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">SEO Meta Description Tag</label>
                    <x-ui.textarea x-model="metaDescription" rows="2" placeholder="SEO description tag for search engines..." />
                </div>
            </x-ui.card>

        </div>

    </div>

    {{-- Reusable Media Picker Component --}}
    <x-media-picker />

</div>

<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
function enterpriseStudio() {
    const dataEl = document.getElementById('post-studio-data');
    const rawData = JSON.parse(dataEl ? dataEl.textContent : '{}');

    return {
        postId: rawData.postId || null,
        title: rawData.title || '',
        subtitle: rawData.subtitle || '',
        slug: rawData.slug || '',
        category: rawData.category || 'SEO & Ranking',
        topics: rawData.topics || [],
        authorName: rawData.authorName || 'Admin Team',
        authorRole: rawData.authorRole || 'SEO Specialist',
        authorAvatar: rawData.authorAvatar || '',
        authorBio: rawData.authorBio || '',
        authorTwitter: rawData.authorTwitter || '',
        authorLinkedin: rawData.authorLinkedin || '',
        featuredImage: rawData.featuredImage || '',
        featuredImageAlt: rawData.featuredImageAlt || '',
        featuredImageCaption: rawData.featuredImageCaption || '',
        videoUrl: rawData.videoUrl || '',
        status: rawData.status || 'published',
        excerpt: rawData.excerpt || '',
        content: rawData.content || '',
        metaTitle: rawData.metaTitle || '',
        metaDescription: rawData.metaDescription || '',
        metaKeywords: rawData.metaKeywords || '',
        canonicalUrl: rawData.canonicalUrl || '',
        ogImage: rawData.ogImage || '',
        robotsMeta: rawData.robotsMeta || 'index, follow',
        schemaType: rawData.schemaType || 'BlogPosting',
        twitterCardType: rawData.twitterCardType || 'summary_large_image',
        isFeatured: rawData.isFeatured || false,
        isPinned: rawData.isPinned || false,
        allowComments: rawData.allowComments !== false,
        tableOfContents: rawData.tableOfContents !== false,
        autoSaveUrl: rawData.autoSaveUrl || '',
        submitUrl: rawData.submitUrl || '',
        csrfToken: rawData.csrfToken || '',

        currentSection: 'editor',
        editorMode: 'visual', // 'visual', 'table', 'html'
        saving: false,
        lastSavedText: '',
        wordCount: 0,
        characterCount: 0,
        readingTime: 1,

        tableBuilder: {
            rows: 3,
            cols: 3,
            theme: 'modern',
            headers: ['Feature', 'Format / Size', 'Recommendation']
        },

        toast: { show: false, message: '', type: 'success' },

        initStudio() {
            this.calculateMetrics();
            this.initTableHeaders();

            this.$nextTick(() => {
                const isDark = document.documentElement.classList.contains('dark') || localStorage.getItem('darkMode') === 'true';

                if (typeof tinymce !== 'undefined') {
                    tinymce.init({
                        selector: '#tinymce-editor',
                        skin: isDark ? 'oxide-dark' : 'oxide',
                        content_css: isDark ? 'dark' : 'default',
                        plugins: 'table code link image media lists advlist autolink preview wordcount visualblocks fullscreen insertdatetime help searchreplace',
                        toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table image media link | code fullscreen',
                        table_toolbar: 'tableprops tabledelete | tableinsertrowbefore tableinsertrowafter tabledeleterow | tableinsertcolbefore tableinsertcolafter tabledeletecol | tablecellprops tablecellvalign',
                        height: 520,
                        branding: false,
                        promotion: false,
                        menubar: 'edit insert view format table tools',
                        valid_elements: '*[*]',
                        extended_valid_elements: '*[*]',
                        valid_children: '+body[style]',
                        content_style: isDark ? `
                            body { font-family: Inter, system-ui, sans-serif; font-size: 15px; line-height: 1.7; color: #f8fafc; background-color: #0f172a; padding: 1rem; }
                            table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; font-size: 0.9rem; }
                            th, td { border: 1px solid #334155; padding: 0.75rem 1rem; text-align: left; }
                            th { background-color: #1e293b; font-weight: 700; color: #f8fafc; }
                            tr:nth-child(even) td { background-color: #1e293b; }
                            code { background: #1e293b; color: #38bdf8; padding: 0.2rem 0.4rem; border-radius: 0.25rem; font-family: monospace; }
                            blockquote { border-left: 4px solid #818cf8; padding-left: 1rem; color: #cbd5e1; font-style: italic; margin: 1.5rem 0; }
                        ` : `
                            body { font-family: Inter, system-ui, sans-serif; font-size: 15px; line-height: 1.7; color: #1e293b; background-color: #ffffff; padding: 1rem; }
                            table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; font-size: 0.9rem; }
                            th, td { border: 1px solid #cbd5e1; padding: 0.75rem 1rem; text-align: left; }
                            th { background-color: #f1f5f9; font-weight: 700; color: #0f172a; }
                            tr:nth-child(even) td { background-color: #f8fafc; }
                            code { background: #f1f5f9; color: #0284c7; padding: 0.2rem 0.4rem; border-radius: 0.25rem; font-family: monospace; }
                            blockquote { border-left: 4px solid #6366f1; padding-left: 1rem; color: #475569; font-style: italic; margin: 1.5rem 0; }
                        `,
                        setup: (editor) => {
                            editor.on('init', () => {
                                editor.setContent(this.content || '');
                            });
                            editor.on('change keyup input', () => {
                                this.content = editor.getContent();
                                this.calculateMetrics();
                            });
                        }
                    });
                }
            });
        },

        insertMediaIntoEditor(asset) {
            const captionHtml = asset.caption ? `<figcaption class="text-xs text-center text-slate-500 mt-2 font-italic">${asset.caption}</figcaption>` : '';
            const figureHtml = `<figure class="my-6 text-center"><img src="${asset.url}" alt="${asset.alt_text || ''}" class="max-w-full h-auto rounded-2xl mx-auto shadow-md">${captionHtml}</figure><p></p>`;

            this.content = (this.content || '') + figureHtml;
            if (typeof tinymce !== 'undefined' && tinymce.get('tinymce-editor')) {
                tinymce.get('tinymce-editor').insertContent(figureHtml);
            }
            this.showToast('Media inserted into article!');
        },

        switchEditorMode(mode) {
            if (this.editorMode === 'visual' && typeof tinymce !== 'undefined' && tinymce.get('tinymce-editor')) {
                this.content = tinymce.get('tinymce-editor').getContent();
            }
            this.editorMode = mode;
            if (mode === 'visual') {
                this.$nextTick(() => {
                    if (typeof tinymce !== 'undefined' && tinymce.get('tinymce-editor')) {
                        tinymce.get('tinymce-editor').setContent(this.content || '');
                    }
                });
            }
        },

        syncFromHtml() {
            this.calculateMetrics();
            if (typeof tinymce !== 'undefined' && tinymce.get('tinymce-editor')) {
                tinymce.get('tinymce-editor').setContent(this.content || '');
            }
        },

        initTableHeaders() {
            const count = Math.max(1, parseInt(this.tableBuilder.cols) || 1);
            while (this.tableBuilder.headers.length < count) {
                this.tableBuilder.headers.push(`Header ${this.tableBuilder.headers.length + 1}`);
            }
        },

        insertGeneratedTable() {
            const rows = Math.max(1, parseInt(this.tableBuilder.rows) || 1);
            const cols = Math.max(1, parseInt(this.tableBuilder.cols) || 1);

            let tableClass = 'w-full my-6 border-collapse text-sm rounded-xl overflow-hidden shadow-sm ';
            if (this.tableBuilder.theme === 'modern') {
                tableClass += 'border border-slate-200 dark:border-slate-800';
            } else if (this.tableBuilder.theme === 'zebra') {
                tableClass += 'border border-slate-200 dark:border-slate-800';
            } else if (this.tableBuilder.theme === 'bordered') {
                tableClass += 'border-2 border-slate-400 dark:border-slate-600';
            } else if (this.tableBuilder.theme === 'dark') {
                tableClass += 'border border-slate-800 bg-slate-900 text-slate-100';
            }

            let html = `<div class="overflow-x-auto my-6"><table class="${tableClass}"><thead><tr class="bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100 font-bold border-b border-slate-300 dark:border-slate-700">`;

            for (let c = 0; c < cols; c++) {
                const headerText = this.tableBuilder.headers[c] || `Column ${c + 1}`;
                html += `<th class="px-4 py-3 text-left font-bold border-r border-slate-200 dark:border-slate-700 last:border-r-0">${headerText}</th>`;
            }
            html += `</tr></thead><tbody>`;

            for (let r = 0; r < rows; r++) {
                const rowBg = (this.tableBuilder.theme === 'zebra' && r % 2 === 1) ? 'bg-slate-50 dark:bg-slate-900/50' : 'bg-white dark:bg-slate-900';
                html += `<tr class="${rowBg} border-b border-slate-200 dark:border-slate-800 hover:bg-slate-100/50 dark:hover:bg-slate-800/50 transition-colors">`;
                for (let c = 0; c < cols; c++) {
                    html += `<td class="px-4 py-3 border-r border-slate-200 dark:border-slate-800 last:border-r-0">Sample Cell Data ${r + 1}.${c + 1}</td>`;
                }
                html += `</tr>`;
            }
            html += `</tbody></table></div><p></p>`;

            this.content = (this.content || '') + html;

            if (typeof tinymce !== 'undefined' && tinymce.get('tinymce-editor')) {
                tinymce.get('tinymce-editor').insertContent(html);
            }

            this.switchEditorMode('visual');
            this.showToast('HTML Table inserted successfully!');
        },

        generateSlug() {
            if (!this.slug || this.slug === '') {
                this.slug = this.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
            }
        },

        toggleTag(tag) {
            if (this.topics.includes(tag)) {
                this.topics = this.topics.filter(t => t !== tag);
            } else {
                this.topics.push(tag);
            }
        },

        calculateMetrics() {
            const text = (this.content || '').replace(/<[^>]*>/g, '');
            this.characterCount = text.length;
            const words = text.trim().split(/\s+/).filter(w => w.length > 0);
            this.wordCount = words.length;
            this.readingTime = Math.max(1, Math.ceil(this.wordCount / 200));
        },

        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3500);
        },

        getPayload() {
            if (typeof tinymce !== 'undefined' && tinymce.get('tinymce-editor')) {
                this.content = tinymce.get('tinymce-editor').getContent();
            }

            return {
                post_id: this.postId,
                title: this.title,
                subtitle: this.subtitle,
                slug: this.slug,
                category: this.category,
                topics: this.topics,
                author_name: this.authorName,
                author_role: this.authorRole,
                author_avatar: this.authorAvatar,
                author_bio: this.authorBio,
                author_twitter: this.authorTwitter,
                author_linkedin: this.authorLinkedin,
                featured_image: this.featuredImage,
                featured_image_alt: this.featuredImageAlt,
                featured_image_caption: this.featuredImageCaption,
                video_url: this.videoUrl,
                excerpt: this.excerpt,
                content: this.content,
                meta_title: this.metaTitle,
                meta_description: this.metaDescription,
                meta_keywords: this.metaKeywords,
                canonical_url: this.canonicalUrl,
                og_image: this.ogImage,
                robots_meta: this.robotsMeta,
                schema_type: this.schemaType,
                twitter_card_type: this.twitterCardType,
                status: this.status,
                is_featured: this.isFeatured,
                is_pinned: this.isPinned,
                allow_comments: this.allowComments,
                table_of_contents: this.tableOfContents
            };
        },

        async autoSave() {
            this.saving = true;
            try {
                const res = await fetch(this.autoSaveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify(this.getPayload())
                });
                const data = await res.json();
                if (data.success) {
                    this.lastSavedText = `Saved at ${data.saved_at}`;
                    this.showToast(`Draft auto-saved at ${data.saved_at}`);
                } else {
                    this.showToast('Save failed', 'error');
                }
            } catch (err) {
                this.showToast('Error saving draft', 'error');
            } finally {
                this.saving = false;
            }
        },

        async updateArticle() {
            this.saving = true;
            try {
                const res = await fetch(this.submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-HTTP-Method-Override': 'PUT',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify(this.getPayload())
                });
                const data = await res.json();
                if (data.success) {
                    this.showToast('Article updated successfully!');
                } else {
                    this.showToast('Update failed', 'error');
                }
            } catch (err) {
                this.showToast('Error updating article', 'error');
            } finally {
                this.saving = false;
            }
        }
    }
}
</script>
@endsection
