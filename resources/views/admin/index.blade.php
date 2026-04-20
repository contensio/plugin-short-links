@extends('contensio::admin.layout')

@section('title', 'Link Shortener')

@section('content')
<div class="p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Link Shortener</h1>
            <p class="mt-1 text-gray-500">Create and manage short URLs on your domain.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('contensio-short-links.settings') }}"
               class="inline-flex items-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                <i class="bi bi-gear"></i> Settings
            </a>
            <a href="{{ route('contensio-short-links.create') }}"
               class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors">
                <i class="bi bi-plus-lg"></i> New link
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Total links</p>
            <p class="text-3xl font-bold text-gray-900">{{ $counts['all'] }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Active</p>
            <p class="text-3xl font-bold text-gray-900">{{ $counts['active'] }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Total clicks</p>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($totalClicks) }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">
        {{ session('success') }}
    </div>
    @endif

    {{-- Status filter --}}
    <div class="flex items-center gap-1 mb-4">
        @foreach(['all' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $key => $label)
        <a href="{{ route('contensio-short-links.index', ['status' => $key]) }}"
           class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
               {{ $status === $key ? 'bg-ember-100 text-ember-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
            {{ $label }}
            <span class="ml-1 text-xs {{ $status === $key ? 'text-ember-500' : 'text-gray-400' }}">{{ $counts[$key] }}</span>
        </a>
        @endforeach
    </div>

    @if($links->isEmpty())
    <div class="bg-white border border-gray-200 rounded-xl py-16 text-center text-gray-400">
        <i class="bi bi-link-45deg text-4xl mb-3 block"></i>
        <p class="text-lg font-medium text-gray-500">No short links yet</p>
        <p class="text-sm mt-1 mb-5">Create your first short URL to get started.</p>
        <a href="{{ route('contensio-short-links.create') }}"
           class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-4 py-2 rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i> New link
        </a>
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Short URL</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Destination</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 w-24">Clicks</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 w-28">Status</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 w-32">Expires</th>
                    <th class="px-5 py-3 w-24"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($links as $link)
                @php $live = $link->isLive(); @endphp
                <tr class="hover:bg-gray-50 transition-colors {{ $live ? '' : 'opacity-60' }}">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <div>
                                @if($link->label)
                                <p class="font-semibold text-gray-900">{{ $link->label }}</p>
                                @endif
                                <div class="flex items-center gap-1.5 {{ $link->label ? 'mt-0.5' : '' }}">
                                    <code class="text-xs text-ember-700 bg-ember-50 px-1.5 py-0.5 rounded font-mono">
                                        {{ url($prefix . '/' . $link->slug) }}
                                    </code>
                                    <button type="button"
                                            onclick="navigator.clipboard.writeText('{{ url($prefix . '/' . $link->slug) }}')"
                                            class="text-gray-300 hover:text-ember-500 transition-colors" title="Copy">
                                        <i class="bi bi-copy text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 max-w-xs">
                        <a href="{{ $link->destination }}" target="_blank" rel="noopener noreferrer"
                           class="text-gray-500 hover:text-ember-600 transition-colors truncate block max-w-xs"
                           title="{{ $link->destination }}">
                            {{ $link->destination }}
                        </a>
                    </td>
                    <td class="px-5 py-4 tabular-nums font-semibold text-gray-700">
                        {{ number_format($link->click_count) }}
                    </td>
                    <td class="px-5 py-4">
                        @if($link->isExpired())
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full">
                            <i class="bi bi-clock-history"></i> Expired
                        </span>
                        @elseif($live)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                            <i class="bi bi-check-circle-fill"></i> Active
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 bg-gray-100 border border-gray-200 px-2 py-0.5 rounded-full">
                            <i class="bi bi-circle"></i> Inactive
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-gray-400 text-xs">
                        {{ $link->expires_at ? \Carbon\Carbon::parse($link->expires_at)->format('M j, Y') : '-' }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('contensio-short-links.edit', $link->id) }}"
                               class="text-gray-400 hover:text-ember-600 transition-colors" title="Edit">
                                <i class="bi bi-pencil text-base"></i>
                            </a>
                            <form method="POST" action="{{ route('contensio-short-links.destroy', $link->id) }}"
                                  onsubmit="return confirm('Delete this short link?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors" title="Delete">
                                    <i class="bi bi-trash text-base"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($links->hasPages())
    <div class="mt-4">{{ $links->links() }}</div>
    @endif
    @endif

</div>
@endsection
