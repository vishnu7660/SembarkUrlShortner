<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Create Short URL
        </h2>
    </x-slot>
    <div class="max-w-3xl mx-auto py-8">
        <form method="POST" action="{{ route('shortUrls.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-2">Original URL</label>
                <input
                    type="url"
                    name="original_url"
                    class="w-full border rounded-lg p-3"
                    placeholder="https://example.com"
                    required>
            </div>
            <button
                type="submit"
                class="px-6 py-2 bg-indigo-600 rounded-lg">
                Generate Short URL
            </button>
        </form>
    </div>
</x-app-layout>
