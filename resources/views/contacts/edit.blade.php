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
                        Edit Contact
                    </h2>
                    <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                        Make changes to {{ $contact->name }} and keep your contact list up to date.
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50">
        <div class="mx-auto max-w-5xl px-4">
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-semibold">There were some problems with your input:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1.4fr)]">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                    <h3 class="text-base font-semibold text-gray-900">
                        Contact details
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        These details are used across your contacts list.
                    </p>

                    <div class="mt-6">
                        <x-contact-form
                            :contact="$contact"
                            :action="route('contacts.update', $contact)"
                            method="PATCH"
                            submit-label="Save changes"
                            :show-cancel="true"
                            :cancel-url="route('contacts.index')"
                        />
                    </div>
                </div>

                <aside class="space-y-4">
                    

                    <div class="rounded-2xl border border-red-100 bg-red-50/70 p-4 text-xs text-red-800">
                        <p class="font-semibold">Danger zone</p>
                        <p class="mt-1">
                            Deleting this contact will remove it from your list permanently.
                        </p>
                        <form
                            method="POST"
                            action="{{ route('contacts.destroy', $contact) }}"
                            class="mt-3"
                            onsubmit="return confirm('Are you sure you want to delete this contact?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-lg border border-red-300 bg-red px-3 py-1.5 text-xs font-medium text-red-700 shadow-sm hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                Delete contact
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>

