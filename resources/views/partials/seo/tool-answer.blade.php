{{-- Answer-first block: one question, one direct answer that AI assistants and featured snippets can quote. --}}
@php($t = config('seo_tools.' . $tool))
<section class="max-w-2xl mx-auto mb-8 rounded-2xl border border-brand-100 bg-brand-50/60 px-5 py-4 text-left" aria-label="Quick answer">
    <h2 class="text-sm font-bold text-brand-700 mb-1">{{ $t['question'] }}</h2>
    <p class="cp-answer text-sm sm:text-base text-gray-700 leading-relaxed">{{ $t['answer'] }}</p>
</section>
