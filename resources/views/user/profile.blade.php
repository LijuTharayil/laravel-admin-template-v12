<x-app-layout :prefix="''" :guard="'web'" :logoutRoute="'logout'" header="{{ __('messages.profile') }}">
    <div class="space-y-12 pb-20">
        <!-- Hero Section -->
        <x-card class="flex flex-col md:flex-row items-center gap-12" padding="p-10 md:p-14">
            <div class="relative shrink-0 group z-10">
                <div
                    class="absolute -inset-4 bg-indigo-500 rounded-[3rem] blur-2xl opacity-10 group-hover:opacity-20 transition duration-1000">
                </div>
                <img id="avatar-preview"
                    src="{{ $user && $user->image ? asset('storage/profile_images/' . $user->image) : 'https://ui-avatars.com/api/?name=' . urlencode(($user->first_name ?? 'User') . ' ' . ($user->last_name ?? '')) . '&background=6366f1&color=fff' }}"
                    alt="Avatar"
                    class="relative w-48 h-48 rounded-full border-4 border-white/5 shadow-2xl transition-transform duration-700 group-hover:scale-105">

                <label for="image-upload"
                    class="absolute -bottom-2 -right-2 w-12 h-12 bg-white text-slate-950 rounded-2xl flex items-center justify-center shadow-2xl cursor-pointer hover:bg-indigo-600 hover:text-white transition-all transform hover:scale-110 z-20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4">
                        </path>
                    </svg>
                </label>
            </div>

            <div class="flex-1 text-center md:text-left space-y-4 relative z-10">
                <x-badge variant="primary">Standard Member</x-badge>
                <h1 class="text-4xl md:text-5xl font-black text-white tracking-tighter leading-tight">
                    {{ $user->first_name }} <span class="text-indigo-400">{{ $user->last_name }}</span>
                </h1>
                <p class="text-slate-400 text-lg font-medium tracking-tight opacity-70">
                    Tuning your personal settings and network identity.
                </p>
            </div>
        </x-card>

        @if (session('success'))
            <x-alert variant="success" title="Success">{{ session('success') }}</x-alert>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-10">
            <div class="xl:col-span-8">
                <x-card title="{{ __('messages.update_profile') }}">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-10">
                        @csrf
                        <input type="file" id="image-upload" name="image" class="hidden"
                            onchange="previewImage(this)">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <x-input label="{{ __('messages.first_name') }}" name="first_name" :value="$user->first_name"
                                required />
                            <x-input label="{{ __('messages.last_name') }}" name="last_name" :value="$user->last_name"
                                required />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <x-input label="{{ __('messages.user_name') }}" name="user_name" :value="$user->user_name"
                                required />
                            <x-input label="{{ __('messages.mobile_number') }}" name="mobile_number" :value="$user->mobile_number"
                                required />
                        </div>

                        <x-input label="{{ __('messages.email') }}" type="email" name="email" :value="$user->email"
                            required />

                        <div class="pt-6">
                            <x-button type="submit">
                                {{ __('messages.save_changes') }}
                            </x-button>
                        </div>
                    </form>
                </x-card>
            </div>

            <div class="xl:col-span-4">
                <x-card title="{{ __('messages.change_password') }}">
                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-8">
                        @csrf
                        <x-input label="{{ __('messages.current_password') }}" type="password" name="current_password"
                            required />
                        <x-input label="{{ __('messages.new_password') }}" type="password" name="new_password"
                            required />
                        <x-input label="{{ __('messages.confirm_password') }}" type="password"
                            name="new_password_confirmation" required />

                        <x-button type="submit" variant="secondary" class="w-full">
                            {{ __('messages.change_password') }}
                        </x-button>
                    </form>
                </x-card>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatar-preview');
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
