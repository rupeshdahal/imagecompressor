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
</style>
@endpush

@section('content')
<div x-data="enterpriseStudio({
    postId: null,
    title: '',
    subtitle: '',
    slug: '',
    category: '{{ $categories->first()->name ?? 'SEO & Ranking' }}',
    topics: [],
    authorName: 'Admin Team',
    authorRole: 'SEO Specialist',
    authorAvatar: '',
    authorBio: '',
    authorTwitter: '',
    authorLinkedin: '',
    featuredImage: '',
    featuredImageAlt: '',
    featuredImageCaption: '',
    videoUrl: '',
    status: 'published',
    excerpt: '',
    content: '',
    metaTitle: '',
    metaDescription: '',
    metaKeywords: '',
    canonicalUrl: '',
    ogImage: '',
    robotsMeta: 'index, follow',
    schemaType: 'BlogPosting',
    twitterCardType: 'summary_large_image',
    isFeatured: false,
    isPinned: false,
    allowComments: true,
    tableOfContents: true,
    autoSaveUrl: '{{ route('admin.blogs.autoSave') }}',
    submitUrl: '{{ route('admin.blogs.store') }}',
    csrfToken: '{{ csrf_token() }}'
})" x-init="initStudio()" class="max-w-7xl mx-auto space-y-6">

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
    <div class="flex flex-wrap gap-2 border-b pb-3 text-sm font-medium" style="border-color: rgb(var(--border));">
        <button type="button" x-on:click="currentSection = 'editor'"
                :class="currentSection === 'editor' ? 'bg-brand-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 border hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-lg transition-all flex items-center gap-2"
                :style="currentSection === 'editor' ? '' : 'border-color: rgb(var(--border));'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
            Content
        </button>
        <button type="button" x-on:click="currentSection = 'media'"
                :class="currentSection === 'media' ? 'bg-brand-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 border hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-lg transition-all flex items-center gap-2"
                :style="currentSection === 'media' ? '' : 'border-color: rgb(var(--border));'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
            Media
        </button>
        <button type="button" x-on:click="currentSection = 'author'"
                :class="currentSection === 'author' ? 'bg-brand-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 border hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-lg transition-all flex items-center gap-2"
                :style="currentSection === 'author' ? '' : 'border-color: rgb(var(--border));'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
            Author
        </button>
        <button type="button" x-on:click="currentSection = 'seo'"
                :class="currentSection === 'seo' ? 'bg-brand-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 border hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-lg transition-all flex items-center gap-2"
                :style="currentSection === 'seo' ? '' : 'border-color: rgb(var(--border));'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            SEO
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
                        <x-ui.label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Article Title *</x-ui.label>
                        <x-ui.input type="text" x-model="title" x-on:input="generateSlug()" placeholder="e.g. How to Compress WebP Images for Maximum Page Speed" class="text-base font-bold h-12" />
                    </div>

                    <div>
                        <x-ui.label class="block text-xs font-semibold text-slate-500 mb-1">Subtitle / Article Tagline</x-ui.label>
                        <x-ui.input type="text" x-model="subtitle" placeholder="e.g. Step-by-step guide to reducing payload sizes without quality loss" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <x-ui.label class="block text-xs font-semibold text-slate-500">URL Slug</x-ui.label>
                            <span class="text-[11px] font-mono text-slate-400" x-text="`https://compresslypro.com/blog/${slug}`"></span>
                        </div>
                        <x-ui.input type="text" x-model="slug" placeholder="how-to-compress-webp-images" class="font-mono text-xs" />
                    </div>
                </x-ui.card>

                {{-- Quill.js Visual WYSIWYG Editor Card --}}
                <x-ui.card class="p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Visual Quill Editor</span>
                            <x-ui.badge variant="brand" x-text="`~${readingTime} min read`"></x-ui.badge>
                        </div>
                        <span class="text-xs text-slate-400 font-mono" x-text="`${wordCount} words | ${characterCount} chars`"></span>
                    </div>

                    {{-- Quill Editor Container --}}
                    <div id="quill-editor-container" class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800">
                        <div id="quill-editor"></div>
                    </div>
                </x-ui.card>

                {{-- Excerpt Card --}}
                <x-ui.card class="p-6 space-y-2">
                    <x-ui.label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Article Summary / Excerpt</x-ui.label>
                    <x-ui.textarea x-model="excerpt" rows="3" placeholder="Summary shown on article listing pages and social feeds..." />
                </x-ui.card>

            </div>

            {{-- SECTION 2: Media & Video Embed --}}
            <div x-show="currentSection === 'media'" class="space-y-6">

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Featured Cover Image</h3>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Cover Image URL</label>
                        <x-ui.input type="text" x-model="featuredImage" placeholder="https://images.unsplash.com/photo-... or /images/banner.webp" class="font-mono text-xs" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Cover Alt Text (SEO)</label>
                            <x-ui.input type="text" x-model="featuredImageAlt" placeholder="Descriptive image text for accessibility..." />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Image Caption / Credit</label>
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
                        <label class="block text-xs font-semibold text-slate-500 mb-1">YouTube / Vimeo Video URL</label>
                        <x-ui.input type="text" x-model="videoUrl" placeholder="https://www.youtube.com/watch?v=..." class="font-mono text-xs" />
                    </div>
                </x-ui.card>

            </div>

            {{-- SECTION 3: Author & Credentials --}}
            <div x-show="currentSection === 'author'" class="space-y-6">

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Author Profile Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Author Name *</label>
                            <x-ui.input type="text" x-model="authorName" placeholder="Rupesh Dahal" />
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
                        <x-ui.input type="text" x-model="authorAvatar" placeholder="https://.../avatar.jpg" class="font-mono text-xs" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Author Bio</label>
                        <x-ui.textarea x-model="authorBio" rows="3" placeholder="Short biography displayed at the bottom of the article..." />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Twitter / X Handle</label>
                            <x-ui.input type="text" x-model="authorTwitter" placeholder="@username" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">LinkedIn Profile URL</label>
                            <x-ui.input type="text" x-model="authorLinkedin" placeholder="https://linkedin.com/in/..." />
                        </div>
                    </div>
                </x-ui.card>

            </div>

            {{-- SECTION 4: Advanced SEO & Schema --}}
            <div x-show="currentSection === 'seo'" class="space-y-6">

                <x-ui.card class="p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Search Engine Metadata &amp; Schema</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">SEO Title Override (meta_title)</label>
                            <x-ui.input type="text" x-model="metaTitle" placeholder="Custom SERP title..." />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">SEO Keywords (comma separated)</label>
                            <x-ui.input type="text" x-model="metaKeywords" placeholder="image compressor, webp, photo size..." />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Canonical URL</label>
                            <x-ui.input type="text" x-model="canonicalUrl" placeholder="https://compresslypro.com/..." class="font-mono text-xs" />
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
                    <label class="block text-xs font-semibold text-slate-500 mb-2">Status</label>
                    <div class="grid grid-cols-3 gap-2 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl text-xs font-bold">
                        <button type="button" x-on:click="status = 'published'" :class="status === 'published' ? 'bg-white dark:bg-slate-900 text-emerald-600 dark:text-emerald-400 shadow-sm' : 'text-slate-500'" class="py-2 rounded-lg transition-all text-center">Published</button>
                        <button type="button" x-on:click="status = 'draft'" :class="status === 'draft' ? 'bg-white dark:bg-slate-900 text-amber-600 dark:text-amber-400 shadow-sm' : 'text-slate-500'" class="py-2 rounded-lg transition-all text-center">Draft</button>
                        <button type="button" x-on:click="status = 'scheduled'" :class="status === 'scheduled' ? 'bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm' : 'text-slate-500'" class="py-2 rounded-lg transition-all text-center">Schedule</button>
                    </div>
                </div>

                {{-- Toggles --}}
                <div class="space-y-3 pt-3 border-t text-xs font-semibold" style="border-color: rgb(var(--border));">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            Featured Article
                        </span>
                        <x-ui.switch ::checked="isFeatured" x-on:change="isFeatured = $event.target.checked" />
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="currentColor" viewBox="0 0 24 24"><path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
                            Pin to Top
                        </span>
                        <x-ui.switch ::checked="isPinned" x-on:change="isPinned = $event.target.checked" />
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                            Auto Table of Contents
                        </span>
                        <x-ui.switch ::checked="tableOfContents" x-on:change="tableOfContents = $event.target.checked" />
                    </div>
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
                    <x-ui.label class="block text-xs font-semibold text-slate-500 mb-1">SEO Meta Description Tag</x-ui.label>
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
function enterpriseStudio(config) {
    return {
        postId: config.postId,
        title: config.title,
        subtitle: config.subtitle || '',
        slug: config.slug,
        category: config.category,
        topics: config.topics || [],
        authorName: config.authorName,
        authorRole: config.authorRole,
        authorAvatar: config.authorAvatar || '',
        authorBio: config.authorBio || '',
        authorTwitter: config.authorTwitter || '',
        authorLinkedin: config.authorLinkedin || '',
        featuredImage: config.featuredImage || '',
        featuredImageAlt: config.featuredImageAlt || '',
        featuredImageCaption: config.featuredImageCaption || '',
        videoUrl: config.videoUrl || '',
        status: config.status,
        excerpt: config.excerpt,
        content: config.content,
        metaTitle: config.metaTitle || '',
        metaDescription: config.metaDescription || '',
        metaKeywords: config.metaKeywords || '',
        canonicalUrl: config.canonicalUrl || '',
        ogImage: config.ogImage || '',
        robotsMeta: config.robotsMeta || 'index, follow',
        schemaType: config.schemaType || 'BlogPosting',
        twitterCardType: config.twitterCardType || 'summary_large_image',
        isFeatured: config.isFeatured || false,
        isPinned: config.isPinned || false,
        allowComments: config.allowComments !== false,
        tableOfContents: config.tableOfContents !== false,

        currentSection: 'editor',
        quill: null,
        saving: false,
        lastSavedText: '',
        wordCount: 0,
        characterCount: 0,
        readingTime: 1,

        toast: { show: false, message: '', type: 'success' },

        initStudio() {
            this.$nextTick(() => {
                this.quill = new Quill('#quill-editor', {
                    theme: 'snow',
                    placeholder: 'Write article content here...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            ['blockquote', 'code-block'],
                            ['link', 'image', 'video'],
                            ['clean']
                        ]
                    }
                });

                if (this.content) {
                    this.quill.root.innerHTML = this.content;
                }

                this.quill.on('text-change', () => {
                    this.content = this.quill.root.innerHTML;
                    this.calculateMetrics();
                });

                this.calculateMetrics();
            });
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
                const res = await fetch(config.autoSaveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken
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
                const res = await fetch(config.submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken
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
