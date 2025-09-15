<x-apps>
    <div class="min-h-screen pb-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col md:flex-row">
                        <!-- Sidebar -->
                        <div class="w-full md:w-1/4 mb-6 md:mb-0 md:pr-6">
                            <div class="flex flex-col items-center text-center mb-6">
                                <img id="current-avatar" src="{{ Auth::user()->getAvatarUrl() }}" alt="Avatar"
                                    class="w-32 h-32 rounded-full border-4 border-gray-200 dark:border-gray-600 mb-4">
                                <h2 class="text-xl font-bold">{{ $user->name }}</h2>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                                <div class="mt-2">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->getRoleBadgeClass() }}">
                                        {{ $user->getRoleDisplayName() }}
                                    </span>
                                </div>

                                <!-- Organization Info -->
                                @if($user->village || $user->group)
                                <div class="mt-4 w-full border-t border-gray-200 dark:border-gray-700 pt-4">
                                    <div class="flex flex-col space-y-1 items-center">
                                        @if($user->village)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                            </svg>
                                            <span class="text-sm">{{ $user->village->village }}</span>
                                        </div>
                                        @endif

                                        @if($user->group)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg>
                                            <span class="text-sm">{{ $user->group->group }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                <button type="button" id="change-avatar-btn"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Ganti Avatar
                                </button>
                            </div>

                            <div class="mt-4">
                                <nav class="flex flex-col space-y-1">
                                    <button type="button" data-tab="profile-info"
                                        class="profile-tab text-left px-4 py-2 rounded-md bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300">
                                        <span class="flex items-center">
                                            <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            Informasi Profil
                                        </span>
                                    </button>
                                    <button type="button" data-tab="security"
                                        class="profile-tab text-left px-4 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <span class="flex items-center">
                                            <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                            </svg>
                                            Keamanan Akun
                                        </span>
                                    </button>
                                </nav>
                            </div>
                        </div>

                        <!-- Main Content -->
                        <div class="w-full md:w-3/4 md:pl-6 md:border-l border-gray-200 dark:border-gray-700">
                            <!-- Tab Content: Profile Information -->
                            <div id="profile-info" class="tab-content">
                                <div class="mb-6">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Informasi Profil</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                        Update informasi profil dan alamat email akun Anda.
                                    </p>
                                </div>

                                @include('profile.partials.update-profile-information-form')
                            </div>

                            <!-- Tab Content: Security -->
                            <div id="security" class="tab-content hidden">
                                <div class="mb-6">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Keamanan Akun</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                        Pastikan akun Anda menggunakan password yang kuat untuk menjaga keamanan.
                                    </p>
                                </div>

                                @include('profile.partials.update-password-form')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Avatar Selection Modal -->
    <div id="avatar-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
        <!-- Modal container dengan ukuran yang tetap, tidak terlalu besar -->
        <div class="bg-gray-800 rounded-lg shadow-xl w-[450px] overflow-hidden">
            <!-- Header modal -->
            <div class="p-4 flex justify-between items-center">
                <h3 class="text-lg font-medium text-white">Pilih Avatar</h3>
                <button id="close-avatar-modal" class="text-gray-400 hover:text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Konten modal -->
            <div class="px-5 pb-4">
                <!-- Avatar baris pertama -->
                <div class="grid grid-cols-4 gap-5 mb-5">
                    @for ($i = 1; $i <= 4; $i++) <div class="avatar-option cursor-pointer hover:bg-gray-700 rounded-lg p-2 
            {{ Auth::user()->avatar_id == $i ? 'ring-2 ring-primary-500 bg-gray-700' : '' }}"
                        data-avatar-id="{{ $i }}">
                        <img src="{{ asset('img/avatars/avatar-' . $i . '.png') }}" alt="Avatar {{ $i }}"
                            class="rounded-full w-full">
                </div>
                @endfor
            </div>

            <!-- Avatar baris kedua -->
            <div class="grid grid-cols-4 gap-5 mb-5">
                @for ($i = 5; $i <= 8; $i++) <div class="avatar-option cursor-pointer hover:bg-gray-700 rounded-lg p-2 
            {{ Auth::user()->avatar_id == $i ? 'ring-2 ring-primary-500 bg-gray-700' : '' }}"
                    data-avatar-id="{{ $i }}">
                    <img src="{{ asset('img/avatars/avatar-' . $i . '.png') }}" alt="Avatar {{ $i }}" class="rounded-full w-full">
            </div>
            @endfor
        </div>

        <!-- Avatar baris ketiga -->
        <div class="grid grid-cols-4 gap-5 mb-5">
            @for ($i = 9; $i <= 12; $i++) <div class="avatar-option cursor-pointer hover:bg-gray-700 rounded-lg p-2 
            {{ Auth::user()->avatar_id == $i ? 'ring-2 ring-primary-500 bg-gray-700' : '' }}"
                data-avatar-id="{{ $i }}">
                <img src="{{ asset('img/avatars/avatar-' . $i . '.png') }}" alt="Avatar {{ $i }}" class="rounded-full w-full">
        </div>
        @endfor
    </div>

    <!-- Avatar baris keempat -->
    <div class="grid grid-cols-4 gap-5">
        @for ($i = 13; $i <= 16; $i++) <div class="avatar-option cursor-pointer hover:bg-gray-700 rounded-lg p-2 
            {{ Auth::user()->avatar_id == $i ? 'ring-2 ring-primary-500 bg-gray-700' : '' }}"
            data-avatar-id="{{ $i }}">
            <img src="{{ asset('img/avatars/avatar-' . $i . '.png') }}" alt="Avatar {{ $i }}" class="rounded-full w-full">
    </div>
    @endfor
    </div>
    </div>

    <!-- Footer modal -->
    <div class="border-t border-gray-700 p-4 flex justify-end">
        <form id="update-avatar-form" action="{{ route('profile.update-avatar') }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="avatar_id" id="selected-avatar-id" value="{{ Auth::user()->avatar_id }}">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 active:bg-primary-900 focus:outline-none focus:border-primary-900 focus:ring ring-primary-300 disabled:opacity-25 transition ease-in-out duration-150">
                Simpan Avatar
            </button>
        </form>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab Switching
            const tabButtons = document.querySelectorAll('.profile-tab');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Update active tab button
                    tabButtons.forEach(btn => {
                        btn.classList.remove('bg-primary-50', 'dark:bg-primary-900/20', 'text-primary-700',
                            'dark:text-primary-300');
                        btn.classList.add('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100',
                            'dark:hover:bg-gray-700');
                    });

                    button.classList.remove('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100',
                        'dark:hover:bg-gray-700');
                    button.classList.add('bg-primary-50', 'dark:bg-primary-900/20', 'text-primary-700',
                        'dark:text-primary-300');

                    // Show selected tab content
                    const tabId = button.getAttribute('data-tab');
                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                    });
                    document.getElementById(tabId).classList.remove('hidden');
                });
            });

            // Avatar Modal
            const avatarModal = document.getElementById('avatar-modal');
            const changeAvatarBtn = document.getElementById('change-avatar-btn');
            const closeAvatarModalBtn = document.getElementById('close-avatar-modal');
            const avatarOptions = document.querySelectorAll('.avatar-option');
            const selectedAvatarIdInput = document.getElementById('selected-avatar-id');
            const currentAvatar = document.getElementById('current-avatar');

            changeAvatarBtn.addEventListener('click', () => {
                avatarModal.classList.remove('hidden');
            });

            closeAvatarModalBtn.addEventListener('click', () => {
                avatarModal.classList.add('hidden');
            });

            // Close modal when clicking outside
            avatarModal.addEventListener('click', (e) => {
                if (e.target === avatarModal) {
                    avatarModal.classList.add('hidden');
                }
            });

            // Select avatar
            avatarOptions.forEach(option => {
                option.addEventListener('click', () => {
                    // Reset all options
                    avatarOptions.forEach(opt => {
                        opt.classList.remove('ring-2', 'ring-primary-500', 'bg-primary-50', 'dark:bg-primary-900/20');
                    });

                    // Highlight selected option
                    option.classList.add('ring-2', 'ring-primary-500', 'bg-primary-50', 'dark:bg-primary-900/20');

                    // Update form input
                    const avatarId = option.getAttribute('data-avatar-id');
                    selectedAvatarIdInput.value = avatarId;

                    // Update current avatar preview
                    currentAvatar.src = `/img/avatars/avatar-${avatarId}.png`;
                });
            });
        });
    </script>
</x-apps>