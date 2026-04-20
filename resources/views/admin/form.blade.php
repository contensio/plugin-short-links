@extends('contensio::admin.layout')

@section('title', $link ? 'Edit Short Link' : 'New Short Link')

@section('content')
<div class="p-6 max-w-2xl">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('contensio-short-links.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="bi bi-arrow-left text-lg"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">
            {{ $link ? 'Edit Short Link' : 'New Short Link' }}
        </h1>
    </div>

    @if($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST"
          action="{{ $link ? route('contensio-short-links.update', $link->id) : route('contensio-short-links.store') }}"
          class="space-y-6">
        @csrf
        @if($link) @method('PUT') @endif

        {{-- URL --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-900">Short URL</h2>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">
                    Slug <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-0">
                    <span class="border border-r-0 border-gray-300 rounded-l-lg px-3 py-2 text-sm text-gray-400 bg-gray-50 whitespace-nowrap shrink-0">
                        {{ url($prefix . '/') }}
                    </span>
                    <input id="slug" name="slug" type="text" required maxlength="100"
                           value="{{ old('slug', $link?->slug) }}"
                           pattern="[a-z0-9\-]+"
                           class="flex-1 border border-gray-300 rounded-r-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                           placeholder="my-link">
                </div>
                <p class="mt-1 text-xs text-gray-400">Lowercase letters, numbers, and hyphens only. Must be unique.</p>
                @if(! $link)
                <button type="button"
                        onclick="document.getElementById('slug').value = Math.random().toString(36).slice(2, 8)"
                        class="mt-1.5 text-xs text-ember-600 hover:text-ember-700 font-medium">
                    Generate random slug
                </button>
                @endif
            </div>

            <div>
                <label for="destination" class="block text-sm font-medium text-gray-700 mb-1">
                    Destination URL <span class="text-red-500">*</span>
                </label>
                <input id="destination" name="destination" type="url" required maxlength="2000"
                       value="{{ old('destination', $link?->destination) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                       placeholder="https://example.com/very/long/url">
                <p class="mt-1 text-xs text-gray-400">The full URL visitors will be redirected to.</p>
            </div>

            <div>
                <label for="label" class="block text-sm font-medium text-gray-700 mb-1">
                    Label <span class="text-gray-400 font-normal">(optional)</span>
                </label>
                <input id="label" name="label" type="text" maxlength="150"
                       value="{{ old('label', $link?->label) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                       placeholder="A human-readable name for this link">
            </div>
        </div>

        {{-- Options --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-900">Options</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="redirect_type" class="block text-sm font-medium text-gray-700 mb-1">Redirect type</label>
                    <select id="redirect_type" name="redirect_type"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                        <option value="302" {{ old('redirect_type', $link?->redirect_type ?? ($defaultType ?? 302)) == 302 ? 'selected' : '' }}>
                            302 - Temporary
                        </option>
                        <option value="301" {{ old('redirect_type', $link?->redirect_type ?? ($defaultType ?? 302)) == 301 ? 'selected' : '' }}>
                            301 - Permanent (cached by browsers)
                        </option>
                    </select>
                    <p class="mt-1 text-xs text-gray-400">Use 302 unless you are sure the destination will never change.</p>
                </div>

                <div>
                    <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-1">
                        Expiry date <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <input id="expires_at" name="expires_at" type="date"
                           value="{{ old('expires_at', $link?->expires_at ? \Carbon\Carbon::parse($link->expires_at)->format('Y-m-d') : '') }}"
                           min="{{ now()->addDay()->format('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                    <p class="mt-1 text-xs text-gray-400">Link stops redirecting after this date.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="status" value="active"
                               class="text-ember-500 focus:ring-ember-400"
                               {{ old('status', $link?->status ?? 'active') === 'active' ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="status" value="inactive"
                               class="text-ember-500 focus:ring-ember-400"
                               {{ old('status', $link?->status) === 'inactive' ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">Inactive</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('contensio-short-links.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
            <button type="submit"
                    class="bg-ember-500 hover:bg-ember-600 text-white font-semibold px-6 py-2.5 rounded-lg transition-colors">
                {{ $link ? 'Save changes' : 'Create link' }}
            </button>
        </div>

    </form>
</div>
@endsection
