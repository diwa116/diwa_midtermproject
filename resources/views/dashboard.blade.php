<x-layouts.app :title="__('VillyFit - Dashboard')">
    <div class="p-4 md:p-8 bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 min-h-screen">
        <!-- Header -->
        <div class="mb-6 md:mb-8">
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 bg-clip-text text-transparent">Dashboard</h1>
            <p class="text-gray-600 mt-2 font-medium">Welcome back! Here's your gym overview</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div id="successMessage" class="mb-6 bg-gradient-to-r from-green-500 to-emerald-500 text-white p-4 rounded-2xl shadow-lg transform transition-all duration-300 animate-slide-in">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
            <!-- Total Members -->
            <div class="bg-white rounded-3xl shadow-xl p-6 border-l-4 border-purple-500 transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide">Total Members</p>
                        <p class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent mt-2">{{ $totalMembers }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-4 rounded-2xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active Members -->
            <div class="bg-white rounded-3xl shadow-xl p-6 border-l-4 border-pink-500 transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide">Active Members</p>
                        <p class="text-4xl font-bold bg-gradient-to-r from-pink-500 to-rose-500 bg-clip-text text-transparent mt-2">{{ $activeMembers }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-pink-500 to-rose-500 p-4 rounded-2xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white rounded-3xl shadow-xl p-6 border-l-4 border-blue-500 transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide">Total Revenue</p>
                        <p class="text-4xl font-bold bg-gradient-to-r from-blue-500 to-cyan-500 bg-clip-text text-transparent mt-2">₱{{ number_format($totalRevenue, 2) }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-cyan-500 p-4 rounded-2xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add New Member Form -->
        <div class="bg-white rounded-3xl shadow-xl p-6 md:p-8 mb-6 md:mb-8 border-t-4 border-gradient-to-r from-purple-500 via-pink-500 to-blue-500">
            <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent mb-6">Add New Member</h2>
            <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Phone *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+639123456789" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Join Date -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Join Date *</label>
                        <input type="date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('join_date') border-red-500 @enderror">
                        @error('join_date')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Status *</label>
                        <select name="status" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('status') border-red-500 @enderror">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Membership Plan -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Membership Plan</label>
                        <select name="plan_id" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('plan_id') border-red-500 @enderror">
                            <option value="">No Plan</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }} - ₱{{ number_format($plan->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('plan_id')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photo Upload -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Photo</label>
                        <input type="file" name="photo" accept="image/*" class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        @error('photo')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 hover:from-purple-700 hover:via-pink-600 hover:to-blue-600 text-white font-bold px-8 py-3 rounded-xl shadow-lg transform transition-all duration-300 hover:scale-105">
                        Add Member
                    </button>
                </div>
            </form>
        </div>

        <!-- Members Table Section -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <!-- Search, Filter, Export Form -->
            <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-white">Search</label>
                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name or email"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl
                                focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="text-sm font-bold text-white">Status</label>
                    <select name="status"
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl
                                focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">All</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Apply / Clear -->
                <div class="flex gap-2 md:col-span-2 items-end">
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-purple-600 to-pink-500
                                text-white font-bold px-6 py-3 rounded-xl
                                hover:from-purple-700 hover:to-pink-600 transition-all">
                        Apply
                    </button>

                    <a href="{{ route('dashboard') }}"
                    class="px-6 py-3 border-2 border-gray-300 rounded-xl
                            font-bold text-gray-700 hover:bg-gray-100 transition-all">
                        Clear
                    </a>
                </div>

                <!-- Export -->
                <div class="md:col-span-1 flex items-end">
                    <a href="{{ route('members.export', request()->query()) }}"
                    class="w-full flex items-center justify-center gap-2
                            bg-gradient-to-r from-green-500 to-emerald-500
                            text-white font-bold px-6 py-3 rounded-xl
                            hover:from-green-600 hover:to-emerald-600 transition-all shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export
                    </a>
                </div>
            </form>
        </div>

        <!-- Members Table -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="px-6 py-6 bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500">
                <h2 class="text-2xl font-bold text-white">All Members</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Photo</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Plan</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Join Date</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($members as $member)
                        <tr class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 transition-all duration-200">
                            <td class="px-6 py-4">
                                @if($member->photo)
                                    <img src="{{ asset('storage/' . $member->photo) }}" class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-gray-400">N/A</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">{{ $member->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">{{ $member->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">{{ $member->phone }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($member->plan)
                                    <span class="px-3 py-1 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-full text-xs font-bold shadow">
                                        {{ $member->plan->name }} - ₱{{ number_format($member->plan->price,2) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 font-medium">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($member->status == 'active')
                                    <span class="px-3 py-1 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-full text-xs font-bold shadow">Active</span>
                                @else
                                    <span class="px-3 py-1 bg-gradient-to-r from-red-500 to-rose-500 text-white rounded-full text-xs font-bold shadow">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">{{ $member->join_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <button onclick="openEditModal(
                                    {{ $member->id }},
                                    '{{ addslashes($member->name) }}',
                                    '{{ $member->email }}',
                                    '{{ $member->phone }}',
                                    '{{ $member->join_date->format('Y-m-d') }}',
                                    '{{ $member->status }}',
                                    '{{ $member->plan_id }}',
                                    '{{ $member->photo ? asset('storage/'.$member->photo) : '' }}'
                                )"
                                class="text-purple-600 hover:text-purple-800 font-bold mr-4 transition-colors">
                                    Edit
                                </button>

                                <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Move this member to trash?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold transition-colors">Trash</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500 font-medium">
                                No members yet. Start by adding your first member!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 backdrop-blur-sm">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl transform transition-all">
                    <div class="flex justify-between items-center border-b px-6 py-4">
                        <h3 class="text-xl font-bold text-gray-700">Edit Member</h3>
                        <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-700">&times;</button>
                    </div>
                    <form id="editForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="px-6 py-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                                <input type="text" name="name" id="editName" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" id="editEmail" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Phone</label>
                                <input type="text" name="phone" id="editPhone" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Join Date</label>
                                <input type="date" name="join_date" id="editJoinDate" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Status</label>
                                <select name="status" id="editStatus" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Membership Plan</label>
                                <select name="plan_id" id="editPlan" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">No Plan</option>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}">{{ $plan->name }} - ₱{{ number_format($plan->price,2) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Photo</label>
                                <input type="file" name="photo" accept="image/*" class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <div class="mt-2">
                                    <img id="currentPhoto" src="" alt="Current Photo" class="w-24 h-24 rounded-full object-cover hidden">
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 flex justify-end gap-4 border-t">
                            <button type="button" onclick="closeEditModal()" class="px-6 py-2 rounded-xl border font-bold text-gray-700 hover:bg-gray-100">Cancel</button>
                            <button type="submit" class="px-6 py-2 rounded-xl bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-white font-bold hover:scale-105 transform transition-all">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script>
        function openEditModal(id, name, email, phone, join_date, status, plan_id, photo) {
            const form = document.getElementById('editForm');
            form.action = `/members/${id}`;
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editPhone').value = phone;
            document.getElementById('editJoinDate').value = join_date;
            document.getElementById('editStatus').value = status;
            document.getElementById('editPlan').value = plan_id;

            const img = document.getElementById('currentPhoto');
            if(photo) {
                img.src = photo;
                img.classList.remove('hidden');
            } else {
                img.classList.add('hidden');
            }

            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // Auto hide success message
        setTimeout(() => {
            const msg = document.getElementById('successMessage');
            if(msg) msg.remove();
        }, 4000);
    </script>
</x-layouts.app>
