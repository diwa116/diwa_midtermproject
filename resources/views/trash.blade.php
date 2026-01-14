<x-layouts.app :title="__('VillyFit-Trash')">
    <div class="p-4 md:p-8 bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 min-h-screen">

        <!-- Header -->
        <div class="mb-6 md:mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-red-500 via-pink-500 to-purple-600 bg-clip-text text-transparent">
                    Trash
                </h1>
                <p class="text-gray-600 mt-2 font-medium">
                    Restore deleted member or remove them permanently
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="px-6 py-3 bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500
                      hover:from-purple-700 hover:via-pink-600 hover:to-blue-600
                      text-white font-bold rounded-xl shadow-lg transition-all hover:scale-105">
                Back to Dashboard
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div id="successMessage"
                 class="mb-6 bg-gradient-to-r from-green-500 to-emerald-500 text-white p-4 rounded-2xl shadow-lg animate-slide-in">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Stats Card -->
        <div class="mb-6 bg-white rounded-3xl shadow-xl p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide">
                        Members in Trash
                    </p>
                    <p class="text-4xl font-bold bg-gradient-to-r from-red-500 to-pink-500 bg-clip-text text-transparent mt-2">
                        {{ $members->count() }}
                    </p>
                </div>
                <div class="bg-gradient-to-br from-red-500 to-pink-500 p-4 rounded-2xl shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M4 7h16" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Trash Table -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="px-6 py-6 bg-gradient-to-r from-red-500 via-pink-500 to-purple-600">
                <h2 class="text-2xl font-bold text-white">Deleted Members</h2>
            </div>

            @if($members->isEmpty())
                <div class="px-6 py-16 text-center text-gray-500 font-medium">
                    Trash is empty 🎉
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Member</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Plan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Deleted At</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach($members as $member)
                                <tr class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 transition-all">
                                    <td class="px-6 py-4">
                                        @if($member->photo)
                                            <img src="{{ Storage::url($member->photo) }}"
                                                 class="h-16 w-12 rounded-xl object-cover shadow">
                                        @else
                                            <div class="h-16 w-12 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500
                                                        flex items-center justify-center text-white font-bold shadow">
                                                🎬
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        {{ $member->name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 font-medium">
                                        {{ $member->plan->name }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $member->deleted_at->format('M d, Y h:i A') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <form method="POST" action="{{ route('members.restore', $member->id) }}">
                                                @csrf
                                                <button class="px-4 py-2 text-xs font-bold rounded-lg bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-white shadow hover:scale-105 transition">
                                                    Restore
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('members.force-delete', $member->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-4 py-2 text-xs font-bold rounded-lg bg-gradient-to-r from-red-400 to-rose-500 text-white shadow hover:scale-105 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <style>
        @keyframes slide-in {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
    </style>

    <script>
        const successMessage = document.getElementById('successMessage');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.opacity = '0';
                setTimeout(() => successMessage.remove(), 500);
            }, 3000);
        }
    </script>
</x-layouts.app>
