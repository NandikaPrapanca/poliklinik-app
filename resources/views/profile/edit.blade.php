<x-layouts.app title="Profil Saya">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profil Saya
        </h2>
    </div>

    {{-- Informasi Akun --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 mb-6">
        <div class="card-body p-8">
            <h3 class="text-lg font-bold text-slate-800 mb-4">
                Informasi Akun
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Nama</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $user->nama }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Email</p>
                    <p class="text-sm text-slate-700">{{ $user->email }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Role</p>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                @if($user->role === 'pasien' && $user->no_rm)
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">No. RM</p>
                    <p class="text-sm text-slate-700">{{ $user->no_rm }}</p>
                </div>
                @endif

                @if($user->role === 'dokter')
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Poli</p>
                    <p class="text-sm text-slate-700">{{ $user->poli?->nama_poli ?? 'Belum Dipilih' }}</p>
                </div>
                @endif

                @if($user->no_ktp)
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">No. KTP</p>
                    <p class="text-sm text-slate-700">{{ $user->no_ktp }}</p>
                </div>
                @endif

                @if($user->no_hp)
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">No. HP</p>
                    <p class="text-sm text-slate-700">{{ $user->no_hp }}</p>
                </div>
                @endif

                @if($user->alamat)
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Alamat</p>
                    <p class="text-sm text-slate-700">{{ $user->alamat }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Ganti Password --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-8">
            <h3 class="text-lg font-bold text-slate-800 mb-6">
                Ganti Password
            </h3>

            <form action="{{ route('profile.password.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-8">

                    {{-- Password Lama --}}
                    <div class="mb-5">
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center w-full px-4 py-2 rounded-lg border-2 bg-white
                                    @error('current_password') border-red-500 focus-within:border-red-500 @else border-slate-300 focus-within:border-primary @enderror">
                            <input type="password" name="current_password" id="current_password"
                                placeholder="Masukkan password lama..."
                                class="w-full min-w-0 bg-transparent border-0 p-0 focus:outline-none"
                                required>
                            <button type="button"
                                onclick="togglePassword('current_password', 'toggle_current_password')"
                                class="shrink-0 ml-2 text-slate-400 hover:text-slate-600 cursor-pointer">
                                <i class="fas fa-eye" id="toggle_current_password"></i>
                            </button>
                        </div>
                        @error('current_password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center w-full px-4 py-2 rounded-lg border-2 bg-white
                                    @error('password') border-red-500 focus-within:border-red-500 @else border-slate-300 focus-within:border-primary @enderror">
                            <input type="password" name="password" id="password"
                                placeholder="Masukkan password baru..."
                                class="w-full min-w-0 bg-transparent border-0 p-0 focus:outline-none"
                                required>
                            <button type="button"
                                onclick="togglePassword('password', 'toggle_password')"
                                class="shrink-0 ml-2 text-slate-400 hover:text-slate-600 cursor-pointer">
                                <i class="fas fa-eye" id="toggle_password"></i>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="mb-5">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center w-full px-4 py-2 rounded-lg border-2 bg-white
                                    @error('password_confirmation') border-red-500 focus-within:border-red-500 @else border-slate-300 focus-within:border-primary @enderror">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                placeholder="Ulangi password baru..."
                                class="w-full min-w-0 bg-transparent border-0 p-0 focus:outline-none"
                                required>
                            <button type="button"
                                onclick="togglePassword('password_confirmation', 'toggle_password_confirmation')"
                                class="shrink-0 ml-2 text-slate-400 hover:text-slate-600 cursor-pointer">
                                <i class="fas fa-eye" id="toggle_password_confirmation"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Submit Button --}}
                <div>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-primary hover:bg-primary/90
                               text-white font-semibold text-sm transition">
                        <i class="fas fa-save mr-1"></i> Simpan Password
                    </button>
                </div>

            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
    @endpush

</x-layouts.app>
