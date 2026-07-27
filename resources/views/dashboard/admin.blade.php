<div class="space-y-8">

    <div class="bg-white rounded-xl shadow-md border border-gray-200">

        <div class="flex justify-between items-center px-6 py-5 border-b">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Admin Dashboard
                </h1>

                <p class="text-gray-600 mt-1">
                    Manage your company users and short URLs.
                </p>
            </div>

            <a href="{{ route('invitations.create', ['role' => 'Member']) }}"
                style="background-color:#2563eb !important;
                color:#ffffff !important;
                padding:12px 20px;
                border:2px solid #1d4ed8;
                border-radius:6px;
                display:inline-block;
                font-size:16px;
                font-weight:bold;
                text-decoration:none;">
                Invite User
            </a>

            <a href="{{ route('shortUrls.create') }}"
                style="background-color:#16a34a !important;
                color:#ffffff !important;
                padding:12px 20px;
                border:2px solid #15803d;
                border-radius:6px;
                display:inline-block;
                font-size:16px;
                font-weight:bold;
                text-decoration:none;">
                Create Short URL
            </a>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b">
            <h2 class="text-xl font-bold text-gray-900">
                Team Members
            </h2>
        </div>
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-gray-900">Name</th>
                    <th class="px-6 py-3 text-left text-gray-900">Email</th>
                    <th class="px-6 py-3 text-left text-gray-900">Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teamMembers as $member)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-900">
                            {{ $member->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-900">
                            {{ $member->email }}
                        </td>
                        <td class="px-6 py-4 text-gray-900">
                            {{ $member->role->name }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-6 text-gray-500">
                            No team members found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<br>

<div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden mt-8">

    <div class="px-6 py-5 border-b">
        <h2 class="text-xl font-bold text-gray-900">
            Company Short URLs
        </h2>
    </div>

    <table class="min-w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-gray-900">Short URL</th>
                <th class="px-6 py-3 text-left text-gray-900">Original URL</th>
                <th class="px-6 py-3 text-left text-gray-900">Created By</th>
                <th class="px-6 py-3 text-left text-gray-900">Hits</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shortUrls as $url)
                <tr class="border-b">
                    <td class="px-6 py-4" style="color:#2563eb !important; text-decoration:underline;">
                        {{-- <a href="{{ route('shortUrls.redirect', $url->short_code) }}"
                            style="color:#2563eb !important; text-decoration:underline;">
                            {{ url($url->short_code) }}
                        </a> --}}

                        <a href="{{ route('shortUrls.redirect', $url->short_code) }}"
                            style="color:#2563eb !important; text-decoration:underline;">
                            {{ url('s/' . $url->short_code) }}
                        </a>
                    </td>
                    <td class="px-6 py-4" style="color:#111827 !important;">
                        {{ $url->original_url }}
                    </td>
                    <td class="px-6 py-4" style="color:#111827 !important;">
                        {{ $url->user->name }}
                    </td>
                    <td class="px-6 py-4" style="color:#111827 !important;">
                        {{ $url->hits }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-6" style="color:#6b7280 !important;">
                        No Short URLs Found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4">
        {{ $shortUrls->links() }}
    </div>

</div>
