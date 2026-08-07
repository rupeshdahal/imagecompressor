@extends('layouts.admin')

@section('title', 'Categories Management – CompresslyPro Admin')
@section('header-title', 'Category Management')

@section('content')
<div x-data="{
    showModal: false,
    editMode: false,
    form: { id: null, name: '', slug: '', color: '#6366f1', description: '' },
    openCreate() {
        this.editMode = false;
        this.form = { id: null, name: '', slug: '', color: '#6366f1', description: '' };
        this.showModal = true;
    },
    openEdit(cat) {
        this.editMode = true;
        this.form = { id: cat.id, name: cat.name, slug: cat.slug, color: cat.color || '#6366f1', description: cat.description || '' };
        this.showModal = true;
    }
}" class="max-w-6xl mx-auto space-y-6">

    {{-- Top Header Row --}}
    <div class="flex items-center justify-between bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-sm">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900 dark:text-gray-100">Blog Categories</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Organize blog articles into categories with custom color badges.</p>
        </div>
        <button type="button" x-on:click="openCreate()" class="bg-brand-600 hover:bg-brand-500 text-white font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-brand-500/25 transition-all text-xs flex items-center gap-2">
            + Add New Category
        </button>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl text-sm font-semibold">
        {{ session('success') }}
    </div>
    @endif

    {{-- Categories Table --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                    <th class="py-4 px-6">Badge &amp; Category Name</th>
                    <th class="py-4 px-6">Slug</th>
                    <th class="py-4 px-6">Description</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                @forelse($categories as $cat)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                    <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 flex items-center gap-3">
                        <span class="w-3.5 h-3.5 rounded-full inline-block" style="background-color: {{ $cat->color }}"></span>
                        <span>{{ $cat->name }}</span>
                    </td>
                    <td class="py-4 px-6 font-mono text-xs text-gray-500 dark:text-gray-400">
                        {{ $cat->slug }}
                    </td>
                    <td class="py-4 px-6 text-xs text-gray-500 dark:text-gray-400 max-w-sm truncate">
                        {{ $cat->description ?? '—' }}
                    </td>
                    <td class="py-4 px-6 text-right space-x-2">
                        <button type="button" x-on:click="openEdit({{ $cat }})" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline">
                            Edit
                        </button>
                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete category {{ $cat->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 dark:text-red-400 hover:underline">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-8 px-6 text-center text-gray-500">No categories created yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Create / Edit Modal --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100" x-text="editMode ? 'Edit Category' : 'Create Category'"></h3>

            <form :action="editMode ? `/admin/categories/${form.id}` : '{{ route('admin.categories.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Category Name</label>
                    <input type="text" name="name" x-model="form.name" required placeholder="e.g. Image SEO"
                           class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Badge Color Hex</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="color" x-model="form.color" class="w-10 h-10 rounded-lg cursor-pointer border-0">
                        <input type="text" x-model="form.color" class="flex-1 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-3 py-2 text-xs font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Description</label>
                    <textarea name="description" x-model="form.description" rows="3" placeholder="Category summary..."
                              class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" x-on:click="showModal = false" class="px-4 py-2 rounded-xl text-xs font-semibold hover:bg-gray-100 dark:hover:bg-gray-800">Cancel</button>
                    <button type="submit" class="bg-brand-600 text-white font-bold px-5 py-2 rounded-xl text-xs shadow-lg shadow-brand-500/25 hover:bg-brand-500">Save Category</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
