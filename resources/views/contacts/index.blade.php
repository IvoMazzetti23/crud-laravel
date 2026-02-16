<x-app-layout>
    <x-slot name="header">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-2">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-900 sm:text-2xl">
                        Contacts
                    </h2>
                    <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                        Keep your important people organized in one simple list.
                    </p>
                </div>
            </div>
        </div>
         @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                    @if(!Auth::check())
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>
                    @endif
                </div>
            @endif
    </x-slot>

    <div class="py-8">
        <div class="mx-auto flex max-w-5xl flex-col gap-6 px-4">

            @if(session('success'))
                <div class="flex items-center rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293A1 1 0 006.293 10.707l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-semibold">There were some problems with your input:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <form
                        method="GET"
                        action="{{ route('contacts.index') }}"
                        class="flex w-full flex-1 flex-col gap-2 sm:flex-row sm:items-center sm:gap-3"
                    >
                        <div class="relative flex w-full items-center">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-4.35-4.35M17 10.5A6.5 6.5 0 1110.5 4 6.5 6.5 0 0117 10.5z" />
                                </svg>
                            </div>
                            <input
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search by name, email, or phone..."
                                aria-label="Search contacts"
                                class="block w-full rounded-full border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/70 transition duration-150 ease-in-out"
                            >
                        </div>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150 ease-in-out"
                        >
                            Search
                        </button>
                    </form>

                    @auth
                        <button
                            type="button"
                            x-data
                            x-on:click="$dispatch('open-contact-modal')"
                            class="inline-flex p-2 mb-4 items-center justify-center rounded-full border border-indigo-200 bg-indigo-50 px-5 py-2.5 text-sm font-medium text-indigo-700 shadow-sm hover:bg-indigo-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                        >
                            + Add Contact
                        </button>
                    @endauth
                </div>
                <div class="overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            @auth
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            @endauth
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($contacts as $contact)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $contact->name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $contact->contact }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $contact->email }}
                                </td>
                                @auth
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center gap-3">
                                            <a
                                                href="{{ route('contacts.edit', $contact) }}"
                                                class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 shadow-sm hover:bg-indigo-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                                                title="Edit contact"
                                            >
                                                Edit
                                            </a>

                                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 shadow-sm hover:bg-red-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2"
                                                    onclick="return confirm('Are you sure you want to delete this contact?')"
                                                    title="Delete contact"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endauth
                            </tr>
                        @empty
                            <tr>
                                <td colspan="@auth 4 @else 3 @endauth" class="px-6 py-6 text-center text-sm text-gray-400">
                                    No contacts found. @auth Try adding your first one using the button above. @endauth
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2 flex justify-center">
                {{ $contacts->withQueryString()->links() }}
            </div>
        </div>
    </div>

   @auth
    <div
        x-data="{ open: false }"
        x-on:open-contact-modal.window="open = true"
    >
    <div
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 z-30 bg-black bg-opacity-50"
        style="display: none;"
        aria-hidden="true"
        x-on:click="open = false"
    ></div>
        <div
            x-show="open"
            x-transition
            x-transition.origin.top.duration.200ms
            class="fixed inset-0 z-40 flex items-center justify-center px-4"
            style="display: none;"
            aria-modal="true"
            role="dialog"
        >
            <div
                x-show="open"
                x-transition
                x-transition.origin.top.duration.200ms
                class="w-full max-w-xl bg-white rounded-2xl shadow-xl p-6 sm:p-8 transform transition-all"
            >
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Add New Contact</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Fill in the contact details. Name, phone, and email must be unique.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="rounded-full p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition"
                        x-on:click="open = false"
                        aria-label="Close"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 
                                1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 
                                1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 
                                5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 space-y-4">
                    <x-contact-form
                        :contact="null"
                        :action="route('contacts.store')"
                        method="POST"
                        submit-label="Save contact"
                        :show-cancel="false"
                    />

                    <div class="mt-4 flex justify-end">
                        <button
                            type="button"
                            class="rounded-xl border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                            x-on:click="open = false"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <script>
        (function () {
            const form = document.getElementById('contacts-search-form');
            const input = document.getElementById('contacts-search-input');

            if (!form || !input) return;

            let timeoutId = null;

            input.addEventListener('input', function () {
                // Clear any pending submit
                if (timeoutId) {
                    clearTimeout(timeoutId);
                }

                // Debounce the submit so it only fires
                // after the user pauses typing for 300ms
                timeoutId = setTimeout(function () {
                    form.submit();
                }, 300);
            });
        })();
    </script>

</x-app-layout>
