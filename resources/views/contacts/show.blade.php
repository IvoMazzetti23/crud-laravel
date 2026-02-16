<x-app-layout>
    <x-slot name="header">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    onclick="window.location.href='{{ route('contacts.index') }}'"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 shadow-sm hover:bg-gray-50 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    aria-label="Back to contacts"
                >
                    ←
                </button>
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-900 sm:text-2xl">
                        Contact details
                    </h2>
                    <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                        View the full information for this contact.
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50">
        <div class="mx-auto max-w-5xl px-4">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1.4fr)]">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                    <h3 class="text-base font-semibold text-gray-900">
                        Basic information
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        These fields show the core data stored for this contact.
                    </p>

                    <div class="mt-6">
                        <x-contact-form
                            :contact="$contact"
                            :action="route('contacts.update', $contact)"
                            method="PATCH"
                            :readonly="true"
                            :show-cancel="false"
                        />
                    </div>
                </div>

                <aside class="space-y-4">
                    <div class="rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50 via-white to-purple-50 p-6 shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-semibold text-white">
                                {{ strtoupper(substr($contact->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">
                                    {{ $contact->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $contact->email }}
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $contact->updated_at?->diffForHumans() ?? 'Recently updated' }}
                                </p>
                            </div>
                        </div>
                        <dl class="mt-4 space-y-2 text-xs text-gray-600">
                            <div class="flex items-center justify-between">
                                <dt class="text-gray-500">Phone</dt>
                                <dd class="font-medium text-gray-900">{{ $contact->contact }}</dd>
                            </div>
                        </dl>
                    </div>

                    @auth
                        <div class="rounded-2xl border border-gray-200 bg-white p-4 text-xs text-gray-700 shadow-sm space-y-2">
                            <p class="font-semibold text-gray-900">Quick actions</p>
                            <div class="flex flex-wrap gap-2">
                                <a
                                    href="{{ route('contacts.edit', $contact) }}"
                                    class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 shadow-sm hover:bg-indigo-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                                >
                                    Edit contact
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('contacts.destroy', $contact) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this contact?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 shadow-sm hover:bg-red-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>

