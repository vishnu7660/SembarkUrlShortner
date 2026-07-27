<div class="space-y-8">
    <!-- Companies Table -->
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Super Admin Dashboard</h1>
                <p class="mt-1 text-sm text-gray-500">Manage companies and invite client administrators.</p>
            </div>
            {{-- <button class="inline-flex items-center px-4 py-2 font-medium rounded-lg shadow transition">
               Click here to Invite Admin
            </button> --}}

            <a href="{{ route('invitations.create', ['role' => 'Admin']) }}"
                class="inline-flex items-center px-4 py-2 font-medium bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow transition">
                Click here to Invite Admin
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">#
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Company</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Created On</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($companies as $company)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">{{ $company->id }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $company->name }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $company->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-8 text-gray-500">No companies found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $companies->links() }}
        </div>
    </div>

    <!-- All Short URLs Across Every Company -->
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">All Short URLs</h2>
            <p class="mt-1 text-sm text-gray-500">Every short URL across every company.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Short URL</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Original URL</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Company</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Created By</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Hits</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                            Created On</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($shortUrls as $shortUrl)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-mono text-indigo-600">{{ url('/s/' . $shortUrl->short_code) }}
                            </td>
                            <td class="px-6 py-4 text-gray-500 truncate max-w-xs">{{ $shortUrl->original_url }}</td>
                            <td class="px-6 py-4 text-gray-800">{{ $shortUrl->company->name }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $shortUrl->user->name }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $shortUrl->hits }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $shortUrl->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">No short URLs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $shortUrls->links() }}
        </div>
    </div>
</div>
