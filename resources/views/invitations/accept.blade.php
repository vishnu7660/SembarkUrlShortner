<x-guest-layout>

    <form method="POST" action="{{ route('invitations.complete', $invitation->token) }}">
        @csrf

        <h2>Accept Invitation</h2>

        <p>Email: {{ $invitation->email }}</p>

        <div class="mt-4">
            <label>Name</label>

            <input
                type="text"
                name="name"
                class="border rounded w-full"
                required>
        </div>

        <div class="mt-4">
            <label>Password</label>

            <input
                type="password"
                name="password"
                class="border rounded w-full"
                required>
        </div>

        <div class="mt-4">
            <label>Confirm Password</label>

            <input
                type="password"
                name="password_confirmation"
                class="border rounded w-full"
                required>
        </div>

        <button class="mt-6 btn-primary">
            Accept Invitation
        </button>

    </form>

</x-guest-layout>
