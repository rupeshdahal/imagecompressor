@extends('layouts.admin')

@section('title', 'Create Blog Article Studio – CompresslyPro Admin')
@section('header-title', 'Blog Studio (Shadcn UI)')

@section('content')
<div x-data="blogStudio({
    postId: null,
    title: '',
    slug: '',
    category: '{{ $categories->first()->name ?? 'SEO & Ranking' }}',
    topics: [],
    authorName: 'Admin Team',
    authorRole: 'SEO Specialist',
    featuredImage: '',
    status: 'published',
    excerpt: '',
    content: '',
    metaTitle: '',
    metaDescription: '',
    metaKeywords: '',
    canonicalUrl: '',
    ogImage: '',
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

    {{-- Header Bar --}}
    <x-ui.card class="p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.blogs.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline inline-flex items-center gap-1 mb-1">
                    &larr; Back to Articles List
                </a>
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100">Create New Article Studio</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Shadcn UI powered rich editor with live Google SERP preview and auto-save draft.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-400 font-medium" x-text="lastSavedText"></span>
                <x-ui.button variant="outline" x-on:click="autoSave()" ::disabled="saving">
                    <svg x-show="saving" class="animate-spin h-3.5 w-3.5 text-brand-500 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>Save Draft</span>
                </x-ui.button>
                <x-ui.button variant="brand" x-on:click="publishArticle()" ::disabled="saving">
                    Publish Article
                </x-ui.button>
            </div>
        </div>
    </x-ui.card>

    {{-- Main Studio Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left 2 Columns: Main Editor Panel --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Title & Slug Card --}}
            <x-ui.card class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Article Title</label>
                    <x-ui.input type="text" x-model="title" x-on:input="generateSlug()" placeholder="e.g. How to Compress Images for Web: Ultimate Guide 2026" class="text-base font-bold h-12" />
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold text-slate-500">URL Slug</label>
                        <span class="text-[11px] font-mono text-slate-400" x-text="`https://compresslypro.com/blog/${slug}`"></span>
                    </div>
                    <x-ui.input type="text" x-model="slug" placeholder="how-to-compress-images-for-web" class="font-mono text-xs" />
                </div>
            </x-ui.card>

            {{-- Featured Media Section Card --}}
            <x-ui.card class="p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center justify-between">
                    <span>Featured Media Cover Image</span>
                    <span class="text-[10px] text-slate-400">URL / Asset Path</span>
                </h3>

                <div>
                    <x-ui.input type="text" x-model="featuredImage" placeholder="https://images.unsplash.com/photo-... or /images/banner.webp" class="font-mono text-xs mb-3" />

                    <template x-if="featuredImage">
                        <div class="relative rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 max-h-48 bg-slate-100 dark:bg-slate-950 flex items-center justify-center">
                            <img :src="featuredImage" alt="Featured Cover" class="w-full h-48 object-cover">
                        </div>
                    </template>
                </div>
            </x-ui.card>

            {{-- WYSIWYG Editor Card --}}
            <x-ui.card class="p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Editor</span>
                        <x-ui.badge variant="brand" x-text="`~${readingTime} min read`"></x-ui.badge>
                    </div>
                    
                    {{-- Segmented Mode Toggle --}}
                    <div class="inline-flex p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
                        <button type="button" x-on:click="activeTab = 'write'"
                                :class="activeTab === 'write' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 shadow-sm' : 'text-slate-500 hover:text-slate-900 dark:hover:text-slate-100'"
                                class="px-3 py-1 text-xs font-bold rounded-lg transition-all">Write</button>
                        <button type="button" x-on:click="activeTab = 'preview'"
                                :class="activeTab === 'preview' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 shadow-sm' : 'text-slate-500 hover:text-slate-900 dark:hover:text-slate-100'"
                                class="px-3 py-1 text-xs font-bold rounded-lg transition-all">Preview</button>
                    </div>
                </div>

                {{-- Format Toolbar --}}
                <div x-show="activeTab === 'write'" class="flex flex-wrap gap-1.5 p-2 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('h2')">H2</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('h3')">H3</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('b')">B</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('i')">I</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('ul')">• List</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('quote')">“ Quote</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('code')">&lt;/&gt;</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" x-on:click="insertFormat('link')" class="text-brand-600 dark:text-brand-400">🔗 Link</x-ui.button>
                </div>

                {{-- Write Textarea --}}
                <div x-show="activeTab === 'write'">
                    <x-ui.textarea x-model="content" x-on:input="calculateMetrics()" rows="16" required placeholder="Write HTML/Markdown content here..." class="font-mono text-sm leading-relaxed" />
                </div>

                {{-- Preview Box --}}
                <div x-show="activeTab === 'preview'" class="p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl min-h-[350px] prose dark:prose-invert max-w-none">
                    <div x-html="content || '<p class=\'text-slate-400 italic\'>No content written yet...</p>'"></div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <span x-text="`${wordCount} words`"></span>
                    <span x-text="`${characterCount} characters`"></span>
                </div>
            </x-ui.card>

            {{-- Advanced SEO & OpenGraph Section Card --}}
            <x-ui.card class="p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 pb-3">
                    Advanced SEO &amp; OpenGraph Metadata
                </h3>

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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Canonical URL Override</label>
                        <x-ui.input type="text" x-model="canonicalUrl" placeholder="https://compresslypro.com/blog/..." class="font-mono text-xs" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Social OG Image URL (og_image)</label>
                        <x-ui.input type="text" x-model="ogImage" placeholder="https://.../og-cover.png" class="font-mono text-xs" />
                    </div>
                </div>
            </x-ui.card>

            {{-- Excerpt Card --}}
            <x-ui.card class="p-6 space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Article Excerpt</label>
                <x-ui.textarea x-model="excerpt" rows="3" placeholder="Brief summary of article shown on blog index listing..." />
            </x-ui.card>

        </div>

        {{-- Right 1 Column: Studio Controls Panel --}}
        <div class="space-y-6">

            {{-- Publish & Status Card --}}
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
            </x-ui.card>

            {{-- Taxonomy Card: Dynamic Categories & Topics --}}
            <x-ui.card class="p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100">Taxonomy &amp; Topics</h3>
                    <a href="{{ route('admin.categories.index') }}" target="_blank" class="text-[10px] text-brand-600 dark:text-brand-400 hover:underline">Manage CRUD &rarr;</a>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2">Category (from DB)</label>
                    <x-ui.select x-model="category">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2">Select Topic Tags (from DB)</label>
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

            {{-- Author & Role Card --}}
            <x-ui.card class="p-6 space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3">Author Details</h3>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Author Name</label>
                    <x-ui.input type="text" x-model="authorName" placeholder="Admin Team" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Author Role</label>
                    <x-ui.select x-model="authorRole">
                        <option value="SEO Specialist">SEO Specialist</option>
                        <option value="Senior Editor">Senior Editor</option>
                        <option value="Technical Lead">Technical Lead</option>
                        <option value="Guest Writer">Guest Writer</option>
                    </x-ui.select>
                </div>
            </x-ui.card>

            {{-- Live Google SERP Preview Card --}}
            <x-ui.card class="p-6 space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-slate-100 border-b border-slate-200 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <span>Google SERP Preview</span>
                    <x-ui.badge variant="brand">Live</x-ui.badge>
                </h3>

                {{-- SERP Card --}}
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

</div>

<script>
function blogStudio(config) {
    return {
        postId: config.postId,
        title: config.title,
        slug: config.slug,
        category: config.category,
        topics: config.topics || [],
        authorName: config.authorName,
        authorRole: config.authorRole,
        featuredImage: config.featuredImage || '',
        status: config.status,
        excerpt: config.excerpt,
        content: config.content,
        metaTitle: config.metaTitle || '',
        metaDescription: config.metaDescription || '',
        metaKeywords: config.metaKeywords || '',
        canonicalUrl: config.canonicalUrl || '',
        ogImage: config.ogImage || '',

        activeTab: 'write',
        saving: false,
        lastSavedText: '',
        wordCount: 0,
        characterCount: 0,
        readingTime: 1,

        toast: { show: false, message: '', type: 'success' },

        initStudio() {
            this.calculateMetrics();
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

        insertFormat(type) {
            const maps = {
                'h2': '<h2>Section Heading</h2>\n',
                'h3': '<h3>Sub Section Heading</h3>\n',
                'b': '<strong>bold text</strong>',
                'i': '<em>italic text</em>',
                'ul': '<ul>\n  <li>Point 1</li>\n  <li>Point 2</li>\n</ul>\n',
                'quote': '<blockquote>Key takeaway quote...</blockquote>\n',
                'code': '<code>code snippet</code>',
                'link': '<a href="#">Link Text</a>'
            };
            this.content += (maps[type] || '');
            this.calculateMetrics();
        },

        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3500);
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
                    body: JSON.stringify({
                        post_id: this.postId,
                        title: this.title || 'Untitled Draft',
                        slug: this.slug,
                        category: this.category,
                        topics: this.topics,
                        author_name: this.authorName,
                        author_role: this.authorRole,
                        featured_image: this.featuredImage,
                        excerpt: this.excerpt,
                        content: this.content,
                        meta_title: this.metaTitle,
                        meta_description: this.metaDescription,
                        meta_keywords: this.metaKeywords,
                        canonical_url: this.canonicalUrl,
                        og_image: this.ogImage,
                        status: this.status
                    })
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
                    body: JSON.stringify({
                        title: this.title,
                        slug: this.slug,
                        category: this.category,
                        topics: this.topics,
                        author_name: this.authorName,
                        author_role: this.authorRole,
                        featured_image: this.featuredImage,
                        excerpt: this.excerpt,
                        content: this.content,
                        meta_title: this.metaTitle,
                        meta_description: this.metaDescription,
                        meta_keywords: this.metaKeywords,
                        canonical_url: this.canonicalUrl,
                        og_image: this.ogImage,
                        status: 'published'
                    })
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
@endsection
