<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Toast Alerts -->
        @if (session()->has('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- User Table List -->
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-3xl shadow-xl p-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Master Staff & User</h2>
                    <button wire:click="openCreateForm" class="py-2.5 px-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-xl shadow-md hover:shadow-orange-500/10 transition-all duration-200 flex items-center text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah User
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-400">
                                <th class="pb-3 font-semibold">Nama Staff</th>
                                <th class="pb-3 font-semibold">Email / Kontak</th>
                                <th class="pb-3 font-semibold">Role</th>
                                <th class="pb-3 font-semibold">Outlet</th>
                                <th class="pb-3 font-semibold">Status</th>
                                <th class="pb-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($users as $userItem)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 font-bold text-slate-900">{{ $userItem->name }}</td>
                                    <td class="py-4 text-slate-700">
                                        <div class="font-medium text-slate-900">{{ $userItem->email }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5">{{ $userItem->phone ?? '-' }}</div>
                                    </td>
                                    <td class="py-4">
                                        @if($userItem->role === 'ADMIN')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">Admin</span>
                                        @elseif($userItem->role === 'KASIR')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">Kasir</span>
                                        @elseif($userItem->role === 'BAKER')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Baker</span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-slate-600 font-medium">{{ $userItem->outlet->name ?? 'Semua Outlet' }}</td>
                                    <td class="py-4">
                                        @if($userItem->is_active)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-50 text-slate-500 border border-slate-200">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-right space-x-1">
                                        <button wire:click="openEditForm({{ $userItem->id }})" class="p-2 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        @if(Auth::id() !== $userItem->id)
                                            <button onclick="confirm('Apakah Anda yakin ingin menghapus user ini?') || event.stopImmediatePropagation()" wire:click="delete({{ $userItem->id }})" class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">Belum ada staff terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Card Side Panel -->
            <div class="lg:col-span-1">
                @if ($isFormOpen)
                    <div class="bg-white border border-slate-200 rounded-3xl shadow-xl p-6 sticky top-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-slate-800">{{ $isEditMode ? 'Edit User/Staff' : 'Tambah User/Staff' }}</h3>
                            <button wire:click="$set('isFormOpen', false)" class="text-slate-400 hover:text-slate-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <form wire:submit.prevent="save" class="space-y-4">
                            <div>
                                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Nama Lengkap</label>
                                <input type="text" wire:model="name" id="name" placeholder="Andi Saputra" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                                @error('name') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Email</label>
                                <input type="email" wire:model="email" id="email" placeholder="andi@gandara.com" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                                @error('email') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">No. Telepon / HP</label>
                                <input type="text" wire:model="phone" id="phone" placeholder="08XXXXXXXXXX" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                                @error('phone') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Role Akses</label>
                                <select wire:model="role" id="role" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                                    <option value="KASIR">KASIR</option>
                                    <option value="BAKER">BAKER</option>
                                    <option value="ADMIN">ADMIN (Super Admin)</option>
                                </select>
                                @error('role') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            @if($role !== 'ADMIN')
                                <div>
                                    <label for="outlet_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Outlet Penugasan</label>
                                    <select wire:model="outlet_id" id="outlet_id" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                                        <option value="">-- Pilih Outlet --</option>
                                        @foreach($outlets as $out)
                                            <option value="{{ $out->id }}">{{ $out->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('outlet_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <div>
                                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Kata Sandi {{ $isEditMode ? '(Kosongkan jika tidak diubah)' : '' }}</label>
                                <input type="password" wire:model="password" id="password" placeholder="Minimal 8 karakter" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                                @error('password') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" wire:model="is_active" id="is_active" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500 w-4 h-4 cursor-pointer">
                                <label for="is_active" class="ms-2 text-sm text-slate-600 cursor-pointer select-none">User Aktif (Dapat Login)</label>
                            </div>

                            <button type="submit" class="w-full py-3 px-6 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-xl shadow-lg hover:shadow-orange-500/10 transform hover:-translate-y-0.5 transition-all duration-200">
                                {{ $isEditMode ? 'Simpan Perubahan' : 'Tambah User Baru' }}
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-3xl p-8 text-center text-slate-500 sticky top-6">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <p class="text-sm">Klik "Tambah User" atau ikon edit untuk mengelola data user baru.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
