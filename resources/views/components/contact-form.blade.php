@props([
    'contact' => null,
    'action',
    'method' => 'POST',
    'submitLabel' => 'Save',
    'showCancel' => true,
    'cancelUrl' => null,
    'readonly' => false,
])

@php
    $httpMethod = strtoupper($method);
@endphp

@if (! $readonly)
    <form method="POST" action="{{ $action }}" class="space-y-5">
        @csrf
        @if ($httpMethod !== 'POST')
            @method($httpMethod)
        @endif

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">
                Name
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', optional($contact)->name) }}"
                required
                class="mt-1 block w-full rounded-xl border border-gray-300 bg-gray-50/60 py-2.5 px-3 text-sm shadow-sm focus:border-indigo-500 focus:bg-white focus:ring-1 focus:ring-indigo-500"
            >
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="contact" class="block text-sm font-medium text-gray-700">
                    Phone (9 digits)
                </label>
                <input
                    type="text"
                    id="contact"
                    name="contact"
                    value="{{ old('contact', optional($contact)->contact) }}"
                    required
                    class="mt-1 block w-full rounded-xl border border-gray-300 bg-gray-50/60 py-2.5 px-3 text-sm shadow-sm focus:border-indigo-500 focus:bg-white focus:ring-1 focus:ring-indigo-500"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    Email
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', optional($contact)->email) }}"
                    required
                    class="mt-1 block w-full rounded-xl border border-gray-300 bg-gray-50/60 py-2.5 px-3 text-sm shadow-sm focus:border-indigo-500 focus:bg-white focus:ring-1 focus:ring-indigo-500"
                >
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between gap-3">
            @if ($showCancel && $cancelUrl)
                <a
                    href="{{ $cancelUrl }}"
                    class="text-sm font-medium text-gray-500 hover:text-gray-700"
                >
                    Cancel and go back
                </a>
            @else
                <div></div>
            @endif

            <button
                type="submit"
                class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                {{ $submitLabel }}
            </button>
        </div>
    </form>
@else
    <div class="space-y-5">
        <div>
            <p class="text-xs font-medium text-gray-500">
                Name
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
                {{ $contact->name }}
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-xs font-medium text-gray-500">
                    Phone
                </p>
                <p class="mt-1 text-sm font-semibold text-gray-900">
                    {{ $contact->contact }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">
                    Email
                </p>
                <p class="mt-1 text-sm font-semibold text-gray-900">
                    {{ $contact->email }}
                </p>
            </div>
        </div>
    </div>
@endif

