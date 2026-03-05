<x-app-layout :prefix="'admin.'" :guard="'admin'" :logoutRoute="'admin.logout'" header="{{ __('messages.profile') }}">
    <div class="space-y-12 pb-20">
        <!-- Hero Section -->
        <x-card class="flex flex-col md:flex-row items-center gap-12" padding="p-10 md:p-14">
            <div class="relative shrink-0 group z-10">
                <div
                    class="absolute -inset-4 bg-indigo-500 rounded-[3rem] blur-2xl opacity-10 group-hover:opacity-20 transition duration-1000">
                </div>
                <img id="avatar-preview"
                    src="{{ $admin && $admin->image ? asset('storage/profile_images/' . $admin->image) : 'https://ui-avatars.com/api/?name=' . urlencode(($admin->first_name ?? 'Admin') . ' ' . ($admin->last_name ?? '')) . '&background=6366f1&color=fff' }}"
                    alt="Avatar"
                    class="relative w-48 h-48 rounded-[2.5rem] object-cover border-4 border-white/5 shadow-2xl transition-transform duration-700 group-hover:rotate-2">

                <label for="image-upload"
                    class="absolute -bottom-4 -right-4 w-12 h-12 bg-white text-slate-950 rounded-2xl flex items-center justify-center shadow-2xl cursor-pointer hover:bg-indigo-600 hover:text-white transition-all transform hover:scale-110 active:scale-95 z-20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4">
                        </path>
                    </svg>
                </label>
            </div>

            <div class="flex-1 text-center md:text-left space-y-4 relative z-10">
                <x-badge variant="primary">Authorized Administrator</x-badge>
                <h1 class="text-4xl md:text-5xl font-black text-white tracking-tighter leading-tight">
                    Hey, <span class="text-indigo-400">{{ $admin->first_name }}</span>!
                </h1>
                <p class="text-slate-400 text-lg font-medium tracking-tight opacity-70 max-w-xl">
                    Manage your system credentials and administrative presence from your central command hub.
                </p>
                <div
                    class="glass-dark px-6 py-3 rounded-2xl border border-white/5 flex items-center gap-3 w-fit mx-auto md:mx-0">
                    <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest leading-none">Access
                        Key</span>
                    <span
                        class="text-xs font-black text-indigo-400 leading-none">#{{ str_pad($admin->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </x-card>

        @if (session('success'))
            <x-alert variant="success" title="Success">{{ session('success') }}</x-alert>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-10">
            <div class="xl:col-span-8">
                <x-card title="{{ __('messages.update_profile') }}" subtitle="Configure your identity parameters">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-10">
                        @csrf
                        <input type="file" id="image-upload" name="image" class="hidden"
                            onchange="previewImage(this)">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <x-input label="{{ __('messages.first_name') }}" name="first_name" :value="$admin->first_name"
                                required />
                            <x-input label="{{ __('messages.last_name') }}" name="last_name" :value="$admin->last_name"
                                required />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <x-input label="{{ __('messages.user_name') }}" name="user_name" :value="$admin->user_name"
                                required />
                            <x-input label="{{ __('messages.mobile_number') }}" name="mobile_number" :value="$admin->mobile_number"
                                required />
                        </div>

                        <x-input label="{{ __('messages.email') }}" type="email" name="email" :value="$admin->email"
                            required />

                        <div class="pt-6">
                            <x-button type="submit">
                                {{ __('messages.save_changes') }}
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </x-button>
                        </div>
                    </form>
                </x-card>
            </div>

            <div class="xl:col-span-4">
                <x-card title="{{ __('messages.change_password') }}" subtitle="Rotate Security Access">
                    <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-8">
                        @csrf
                        <x-input label="{{ __('messages.current_password') }}" type="password" name="current_password"
                            required />
                        <x-input label="{{ __('messages.new_password') }}" type="password" name="new_password"
                            required />
                        <x-input label="{{ __('messages.confirm_password') }}" type="password"
                            name="new_password_confirmation" required />

                        <x-button type="submit" variant="accent" class="w-full">
                            Rotate Access Key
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
                    preview.style.filter = 'brightness(1.5)';
                    preview.style.transform = 'scale(1.05) rotate(2deg)';
                    setTimeout(() => {
                        preview.style.filter = 'brightness(1)';
                        preview.style.transform = 'scale(1) rotate(0deg)';
                    }, 500);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
