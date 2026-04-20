@extends('contensio::admin.layout')

@section('title', 'Link Shortener Settings')

@section('content')
<div class="p-6 max-w-lg">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('contensio-short-links.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="bi bi-arrow-left text-lg"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Link Shortener Settings</h1>
    </div>

    @if(session('success'))
    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('contensio-short-links.settings.save') }}" class="space-y-6">
        @csrf

        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-900">Redirect URL</h2>

            <div>
                <label for="prefix" class="block text-sm font-medium text-gray-700 mb-1">URL prefix</label>
                <div class="flex items-center gap-0">
                    <span class="border border-r-0 border-gray-300 rounded-l-lg px-3 py-2 text-sm text-gray-400 bg-gray-50 whitespace-nowrap">{{ url('/') }}/</span>
                    <input id="prefix" name="prefix" type="text" required maxlength="50"
                           value="{{ old('prefix', $config['prefix']) }}"
                           pattern="[a-z0-9\-]+"
                           class="flex-1 border border-gray-300 rounded-r-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                           placeholder="go">
                </div>
                <p class="mt-1 text-xs text-gray-400">Lowercase letters, numbers, and hyphens only. Short links will be served at this prefix. Change takes effect on next request.</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-900">Defaults</h2>

            <div>
                <label for="default_redirect_type" class="block text-sm font-medium text-gray-700 mb-1">Default redirect type</label>
                <select id="default_redirect_type" name="default_redirect_type"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                    <option value="302" {{ old('default_redirect_type', $config['default_redirect_type']) == 302 ? 'selected' : '' }}>
                        302 - Temporary
                    </option>
                    <option value="301" {{ old('default_redirect_type', $config['default_redirect_type']) == 301 ? 'selected' : '' }}>
                        301 - Permanent (cached by browsers)
                    </option>
                </select>
                <p class="mt-1 text-xs text-gray-400">Used as the pre-selected option when creating a new link. Use 302 unless destinations rarely change.</p>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-ember-500 hover:bg-ember-600 text-white font-semibold px-6 py-2.5 rounded-lg transition-colors">
                Save settings
            </button>
        </div>

    </form>
</div>
@endsection
