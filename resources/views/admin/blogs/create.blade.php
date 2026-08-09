@extends('layouts.admin')

@section('title', 'Enterprise Blog Studio – CompresslyPro Admin')
@section('header-title', 'Enterprise Blog Studio')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow {
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        border-color: #e2e8f0;
        background-color: #f8fafc;
    }
    .dark .ql-toolbar.ql-snow {
        border-color: #334155;
        background-color: #0f172a;
    }
    .dark .ql-stroke { stroke: #cbd5e1 !important; }
    .dark .ql-fill { fill: #cbd5e1 !important; }
    .dark .ql-picker { color: #cbd5e1 !important; }
    .ql-container.ql-snow {
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0.75rem;
        border-color: #e2e8f0;
        min-height: 400px;
        font-size: 0.95rem;
    }
    .dark .ql-container.ql-snow {
        border-color: #334155;
        background-color: #1e293b;
        color: #f8fafc;
    }
    .ql-editor { min-height: 400px; }
    .ql-editor table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    .ql-editor table td, .ql-editor table th { border: 1px solid #e2e8f0; padding: 0.5rem 0.75rem; }
    .ql-editor table th { background: #f8fafc; font-weight: 600; }
    .dark .ql-editor table td, .dark .ql-editor table th { border-color: #334155; }
    .dark .ql-editor table th { background: #1e293b; }
    .ql-editor pre.ql-code-block { background: #f1f5f9; border-radius: 0.5rem; padding: 1rem; font-family: 'Fira Code', 'Courier New', monospace; font-size: 0.875rem; overflow-x: auto; }
    .dark .ql-editor pre.ql-code-block { background: #0f172a; color: #e2e8f0; }
    .ql-editor img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 0.5rem 0; }
    .ql-editor iframe { max-width: 100%; border-radius: 0.5rem; margin: 0.5rem 0; }
    .ql-editor blockquote { border-left: 4px solid #c7d2fe; padding-left: 1rem; margin: 1rem 0; font-style: italic; color: #6b7280; }
    .dark .ql-editor blockquote { border-color: #4f46e5; color: #94a3b8; }
    .ql-editor a { color: #6366f1; text-decoration: underline; }
    .ql-editor code { background: #f1f5f9; border-radius: 0.25rem; padding: 0.1rem 0.3rem; font-family: 'Fira Code', monospace; font-size: 0.85em; }
    .dark .ql-editor code { background: #1e293b; color: #e2e8f0; }
    .ql-editor h1 { font-size: 1.75rem; font-weight: 800; margin: 1.5rem 0 0.75rem; }
    .ql-editor h2 { font-size: 1.5rem; font-weight: 700; margin: 1.5rem 0 0.75rem; }
    .ql-editor h3 { font-size: 1.25rem; font-weight: 700; margin: 1.25rem 0 0.5rem; }
    .ql-editor h4 { font-size: 1.1rem; font-weight: 600; margin: 1rem 0 0.5rem; }
    .ql-editor h5 { font-size: 1rem; font-weight: 600; margin: 1rem 0 0.5rem; }
    .ql-editor h6 { font-size: 0.9rem; font-weight: 600; margin: 1rem 0 0.5rem; color: #64748b; }
    .dark .ql-editor h6 { color: #94a3b8; }
    .ql-editor p { margin-bottom: 0.75rem; line-height: 1.8; }
    .ql-editor ul, .ql-editor ol { padding-left: 1.5rem; margin-bottom: 1rem; }
    .ql-editor li { margin-bottom: 0.25rem; line-height: 1.7; }
    .ql-editor.ql-blank::before { color: #94a3b8; font-style: italic; }
    .quill-fullscreen { position: fixed !important; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; background: white; padding: 2rem; overflow-y: auto; border-radius: 0 !important; }
    .dark .quill-fullscreen { background: #0f172a; }
    .quill-fullscreen .ql-container { min-height: calc(100vh - 200px) !important; }
    .html-source-view { width: 100%; min-height: 400px; font-family: 'Fira Code', 'Courier New', monospace; font-size: 0.875rem; padding: 1rem; border-radius: 0.75rem; border: 1px solid #e2e8f0; background: #f8fafc; color: #1e293b; resize: vertical; outline: none; }
    .dark .html-source-view { border-color: #334155; background: #0f172a; color: #e2e8f0; }
    .ql-custom-toolbar { display: flex; flex-wrap: wrap; gap: 0.25rem; padding: 0.5rem 0.75rem; background: #f8fafc; border: 1px solid #e2e8f0; border-bottom: none; border-radius: 0.75rem 0.75rem 0 0; align-items: center; }
    .dark .ql-custom-toolbar { background: #0f172a; border-color: #334155; }
    .ql-custom-toolbar button { padding: 0.3rem 0.6rem; border-radius: 0.375rem; font-size: 0.7rem; font-weight: 700; border: 1px solid transparent; background: transparent; color: #475569; cursor: pointer; transition: all 0.15s; display: inline-flex; align-items: center; gap: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em; }
    .ql-custom-toolbar button:hover { background: #e2e8f0; }
    .dark .ql-custom-toolbar button { color: #cbd5e1; }
    .dark .ql-custom-toolbar button:hover { background: #1e293b; }
    .ql-custom-toolbar button.active { background: #6366f1; color: white; }
    .ql-custom-toolbar .divider { width: 1px; height: 1.25rem; background: #e2e8f0; margin: 0 0.25rem; }
    .dark .ql-custom-toolbar .divider { background: #334155; }
</style>
@endpush

@section('content')
{{-- Embed initial post data cleanly as JSON --}}
<script id="post-studio-data" type="application/json">
    {!! json_encode([
        'postId'               => null,
        'title'                => '',
        'subtitle'             => '',
        'slug'                 => '',
        'category'             => $categories->first()->name ?? 'SEO & Ranking',
        'topics'               => [],
        'authorName'           => 'Admin Team',
        'authorRole'           => 'SEO Specialist',
        'authorAvatar'         => '',
        'authorBio'            => '',
        'authorTwitter'        => '',
        'authorLinkedin'       => '',
        'featuredImage'        => '',
        'featuredImageAlt'     => '',
        'featuredImageCaption' => '',
        'videoUrl'             => '',
        'status'               => 'published',
        'excerpt'              => '',
        'content'              => '',
        'metaTitle'            => '',
        'metaDescription'      => '',
        'metaKeywords'         => '',
        'canonicalUrl'         => '',
        'ogImage'              => '',
        'robotsMeta'           => 'index, follow',
        'schemaType'           => 'BlogPosting',
        'twitterCardType'      => 'summary_large_image',
        'isFeatured'           => false,
        'isPinned'             => false,
        'allowComments'        => true,
        'tableOfContents'      => true,
        'autoSaveUrl'          => route('admin.blogs.autoSave'),
        'submitUrl'            => route('admin.blogs.store'),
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
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100">Enterprise Blog Studio</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Quill.js Visual WYSIWYG editor with complete media, author, SEO schema, and search previews.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-400 font-medium" x-text="lastSavedText"></span>
                <x-ui.button variant="outline" x-on:click="autoSave()" ::disabled="saving">
                    <svg x-show="saving" class="animate-spin h-3.5 w-3.5 text-brand-500 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>Auto-Save</span>
                </x-ui.button>
                <x-ui.button variant="brand" x-on:click="publishArticle()" ::disabled="saving">
                    Publish Article
                </x-ui.button>
            </div>
        </div>
    </x-ui.card>

    {{-- Studio Segmented Navigation Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-slate-200 dark:border-slate-800 pb-3 text-xs font-bold">
        <button type="button" x-on:click="currentSection = 'editor'"
                :class="currentSection === 'editor' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-2">
            ✍️ Content &amp; Visual Editor
        </button>
        <button type="button" x-on:click="currentSection = 'media'"
                :class="currentSection === 'media' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-2">
            🖼️ Cover Media &amp; Video
        </button>
        <button type="button" x-on:click="currentSection = 'author'"
                :class="currentSection === 'author' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-2">
            👤 Author &amp; Credentials
        </button>
        <button type="button" x-on:click="currentSection = 'seo'"
                :class="currentSection === 'seo' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800'"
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
                        <x-ui.input type="text" x-model="title" x-on:input="generateSlug()" placeholder="e.g. How to Compress WebP Images for Maximum Page Speed" class="text-base font-bold h-12" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Subtitle / Article Tagline</label>
                        <x-ui.input type="text" x-model="subtitle" placeholder="e.g. Step-by-step guide to reducing payload sizes without quality loss" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400">URL Slug</label>
                            <span class="text-[11px] font-mono text-slate-400" x-text="`https://compresslypro.com/blog/${slug}`"></span>
                        </div>
                        <x-ui.input type="text" x-model="slug" placeholder="how-to-compress-webp-images" class="font-mono text-xs" />
                    </div>
                </x-ui.card>

                {{-- Quill.js Visual WYSIWYG Editor Card --}}
                <x-ui.card class="p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Visual Quill Editor</span>
                            <x-ui.badge variant="brand" x-text="`~${readingTime} min read`"></x-ui.badge>
                        </div>
                        <span class="text-xs text-slate-400 font-mono" x-text="`${wordCount} words | ${characterCount} chars`"></span>
                    </div>

                    {{-- Custom Toolbar: HTML Source, Table, Fullscreen --}}
                    <div class="ql-custom-toolbar" x-show="quillLoaded" x-cloak>
                        <button type="button" x-on:click="toggleHtmlSource()" :class="htmlSourceMode ? 'active' : ''">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            HTML Source
                        </button>
                        <button type="button" x-on:click="insertTable()">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16M4 6v12M10 6v12M16 6v12"/></svg>
                            Insert Table
                        </button>
                        <button type="button" x-on:click="insertRow()">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m-8-8h16"/></svg>
                            Add Row
                        </button>
                        <button type="button" x-on:click="insertColumn()">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 4v16M18 4v16M4 8h20M4 16h20"/></svg>
                            Add Column
                        </button>
                        <div class="divider"></div>
                        <button type="button" x-on:click="toggleFullscreen()" :class="isFullscreen ? 'active' : ''">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4h4M16 4h4v4M4 16v4h4M16 20h4v-4"/></svg>
                            Fullscreen
                        </button>
                    </div>

                    {{-- Quill Editor Container --}}
                    <div x-show="quillLoaded && !htmlSourceMode" x-cloak>
                        <div id="quill-editor-container" class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800">
                            <div id="quill-editor"></div>
                        </div>
                    </div>

                    {{-- HTML Source View --}}
                    <div x-show="quillLoaded && htmlSourceMode" x-cloak>
                        <textarea class="html-source-view" x-model="content" x-on:input="calculateMetrics()" placeholder="Edit raw HTML content here..."></textarea>
                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-2">Switch back to Visual Editor to preview. All HTML tags including tables, code blocks, and embedded content are supported.</p>
                    </div>

                    {{-- Fallback Textarea Container --}}
                    <div x-show="!quillLoaded" x-cloak>
                        <x-ui.textarea x-model="content" x-on:input="calculateMetrics()" rows="14" placeholder="Write article content here (HTML/Markdown)..." class="font-mono text-sm leading-relaxed" />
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
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Cover Image URL</label>
                        <x-ui.input type="text" x-model="featuredImage" placeholder="https://images.unsplash.com/photo-... or /images/banner.webp" class="font-mono text-xs" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Cover Alt Text (SEO)</label>
                            <x-ui.input type="text" x-model="featuredImageAlt" placeholder="Descriptive image text for accessibility..." />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Image Caption / Credit</label>
                            <x-ui.input type="text" x-model="featuredImageCaption" placeholder="Photo by Unsplash / CompresslyPro" />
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
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">YouTube / Vimeo Video URL</label>
                        <x-ui.input type="text" x-model="videoUrl" placeholder="https://www.youtube.com/watch?v=..." class="font-mono text-xs" />
                    </div>
                </x-ui.card>

            </div>

            {{-- SECTION 3: Author & Credentials --}}
            <div x-show="currentSection === 'author'" x-cloak class="space-y-6">

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Author Profile Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Author Name *</label>
                            <x-ui.input type="text" x-model="authorName" placeholder="Rupesh Dahal" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Author Role *</label>
                            <x-ui.select x-model="authorRole">
                                <option value="SEO Specialist">SEO Specialist</option>
                                <option value="Senior Editor">Senior Editor</option>
                                <option value="Technical Lead">Technical Lead</option>
                                <option value="Guest Writer">Guest Writer</option>
                            </x-ui.select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Author Avatar Image URL</label>
                        <x-ui.input type="text" x-model="authorAvatar" placeholder="https://.../avatar.jpg" class="font-mono text-xs" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Author Bio</label>
                        <x-ui.textarea x-model="authorBio" rows="3" placeholder="Short biography displayed at the bottom of the article..." />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Twitter / X Handle</label>
                            <x-ui.input type="text" x-model="authorTwitter" placeholder="@username" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">LinkedIn Profile URL</label>
                            <x-ui.input type="text" x-model="authorLinkedin" placeholder="https://linkedin.com/in/..." />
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
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">SEO Title Override (meta_title)</label>
                            <x-ui.input type="text" x-model="metaTitle" placeholder="Custom SERP title..." />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">SEO Keywords (comma separated)</label>
                            <x-ui.input type="text" x-model="metaKeywords" placeholder="image compressor, webp, photo size..." />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Canonical URL</label>
                            <x-ui.input type="text" x-model="canonicalUrl" placeholder="https://compresslypro.com/..." class="font-mono text-xs" />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Robots Directives</label>
                            <x-ui.select x-model="robotsMeta">
                                <option value="index, follow">index, follow (Default)</option>
                                <option value="noindex, follow">noindex, follow</option>
                                <option value="noindex, nofollow">noindex, nofollow</option>
                            </x-ui.select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Schema Type</label>
                            <x-ui.select x-model="schemaType">
                                <option value="BlogPosting">BlogPosting</option>
                                <option value="TechArticle">TechArticle</option>
                                <option value="HowTo">HowTo</option>
                                <option value="NewsArticle">NewsArticle</option>
                            </x-ui.select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Social OpenGraph Image URL (og_image)</label>
                        <x-ui.input type="text" x-model="ogImage" placeholder="https://.../og-cover.png" class="font-mono text-xs" />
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
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2">Status</label>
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
                        <input type="checkbox" x-model="isFeatured" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 dark:bg-slate-800 dark:border-slate-600">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700 dark:text-slate-300">📌 Pin to Top of Blog List</span>
                        <input type="checkbox" x-model="isPinned" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 dark:bg-slate-800 dark:border-slate-600">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700 dark:text-slate-300">📑 Auto Table of Contents</span>
                        <input type="checkbox" x-model="tableOfContents" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 dark:bg-slate-800 dark:border-slate-600">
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
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2">Primary Category</label>
                    <x-ui.select x-model="category">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2">Select Topic Tags</label>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($topics as $top)
                        <button type="button" x-on:click="toggleTag('{{ $top->name }}')"
                                :class="topics.includes('{{ $top->name }}') ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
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
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">SEO Meta Description Tag</label>
                    <x-ui.textarea x-model="metaDescription" rows="2" placeholder="SEO description tag for search engines..." />
                </div>
            </x-ui.card>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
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
        quill: null,
        quillLoaded: false,
        htmlSourceMode: false,
        isFullscreen: false,
        saving: false,
        lastSavedText: '',
        wordCount: 0,
        characterCount: 0,
        readingTime: 1,

        toast: { show: false, message: '', type: 'success' },

        initStudio() {
            this.calculateMetrics();

            this.$nextTick(() => {
                try {
                    if (typeof Quill !== 'undefined' && document.getElementById('quill-editor')) {
                        this.quill = new Quill('#quill-editor', {
                            theme: 'snow',
                            placeholder: 'Write article content here...',
                            modules: {
                                toolbar: {
                                    container: [
                                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                                        [{ 'font': [] }],
                                        [{ 'size': ['small', false, 'large', 'huge'] }],
                                        ['bold', 'italic', 'underline', 'strike'],
                                        [{ 'script': 'sub' }, { 'script': 'super' }],
                                        [{ 'color': [] }, { 'background': [] }],
                                        [{ 'align': [] }],
                                        [{ 'indent': '-1' }, { 'indent': '+1' }],
                                        [{ 'list': 'ordered' }, { 'list': 'bullet' }, { 'list': 'check' }],
                                        ['blockquote', 'code-block'],
                                        ['link', 'image', 'video'],
                                        ['clean']
                                    ],
                                    handlers: {
                                        image: () => this.imageUploadHandler()
                                    }
                                },
                                table: true
                            }
                        });

                        if (this.content) {
                            this.quill.root.innerHTML = this.content;
                        }

                        this.quill.on('text-change', () => {
                            this.content = this.quill.root.innerHTML;
                            this.calculateMetrics();
                        });

                        this.quillLoaded = true;
                    }
                } catch (err) {
                    console.warn('Quill editor initialization deferred or unavailable:', err);
                }
            });
        },

        toggleHtmlSource() {
            if (this.htmlSourceMode) {
                this.htmlSourceMode = false;
                this.$nextTick(() => {
                    if (this.quill) {
                        this.quill.root.innerHTML = this.content;
                        this.calculateMetrics();
                    }
                });
            } else {
                if (this.quill) {
                    this.content = this.quill.root.innerHTML;
                }
                this.htmlSourceMode = true;
            }
        },

        toggleFullscreen() {
            const container = document.getElementById('quill-editor-container');
            if (container) {
                container.classList.toggle('quill-fullscreen');
                this.isFullscreen = container.classList.contains('quill-fullscreen');
            }
        },

        insertTable() {
            if (this.quill) {
                const tableHTML = '<table><thead><tr><th>Header 1</th><th>Header 2</th><th>Header 3</th></tr></thead><tbody><tr><td>Cell 1</td><td>Cell 2</td><td>Cell 3</td></tr><tr><td>Cell 4</td><td>Cell 5</td><td>Cell 6</td></tr></tbody></table><p><br></p>';
                const range = this.quill.getSelection() || { index: this.quill.getLength(), length: 0 };
                this.quill.clipboard.dangerouslyPasteHTML(range.index, tableHTML);
            }
        },

        insertRow() {
            if (this.quill) {
                const rowHTML = '<tr><td>New Cell</td><td>New Cell</td><td>New Cell</td></tr>';
                const range = this.quill.getSelection() || { index: this.quill.getLength(), length: 0 };
                this.quill.clipboard.dangerouslyPasteHTML(range.index, rowHTML);
            }
        },

        insertColumn() {
            if (this.quill) {
                const colHTML = '<table><thead><tr><th>New Col</th></tr></thead><tbody><tr><td>Cell</td></tr></tbody></table><p><br></p>';
                const range = this.quill.getSelection() || { index: this.quill.getLength(), length: 0 };
                this.quill.clipboard.dangerouslyPasteHTML(range.index, colHTML);
            }
        },

        imageUploadHandler() {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.style.display = 'none';
            document.body.appendChild(input);
            input.onchange = () => {
                const file = input.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const range = this.quill.getSelection();
                        this.quill.insertEmbed(range.index, 'image', e.target.result);
                        this.quill.setSelection(range.index + 1);
                    };
                    reader.readAsDataURL(file);
                }
                document.body.removeChild(input);
            };
            input.click();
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
            return {
                post_id: this.postId,
                title: this.title || 'Untitled Article',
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
                    this.postId = data.post_id;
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

        async publishArticle() {
            this.status = 'published';
            this.saving = true;
            try {
                const res = await fetch(this.submitUrl, {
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
                    this.showToast('Article published successfully!');
                    setTimeout(() => { window.location.href = '{{ route('admin.blogs.index') }}'; }, 1000);
                } else {
                    this.showToast('Validation failed', 'error');
                }
            } catch (err) {
                this.showToast('Error publishing article', 'error');
            } finally {
                this.saving = false;
            }
        }
    }
}
</script>
@endpush
