{{-- Settings hub card for the Link Shortener plugin --}}

@php
    use Contensio\ShortLinks\Models\ShortLink;
    $total  = ShortLink::count();
    $clicks = (int) ShortLink::selectRaw("SUM(COALESCE(JSON_EXTRACT(data, '$.click_count'), 0)) as total")->value('total');
@endphp

<a href="{{ route('contensio-short-links.index') }}"
   class="block bg-white border border-gray-200 rounded-xl p-5 hover:border-ember-300 hover:shadow-sm transition group">
    <div class="flex items-start justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-ember-50 text-ember-500 flex items-center justify-center text-lg">
                <i class="bi bi-link-45deg"></i>
            </div>
            <div>
                <div class="font-semibold text-ink-900 group-hover:text-ember-600 transition-colors">Link Shortener</div>
                <div class="text-sm text-ink-500 mt-0.5">
                    {{ number_format($total) }} {{ Str::plural('link', $total) }}
                    @if($clicks > 0)
                    <span class="text-gray-400">· {{ number_format($clicks) }} clicks</span>
                    @endif
                </div>
            </div>
        </div>
        <i class="bi bi-chevron-right text-gray-400 group-hover:text-ember-500 transition-colors mt-1"></i>
    </div>
</a>
