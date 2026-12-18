<section class="space-y-5">
    <header>
        <h2 class="text-lg font-semibold">Hapus akun</h2>
        <p class="mt-1 text-sm text-muted">
            Setelah akun dihapus, seluruh data akun akan hilang permanen. Simpan dulu data yang ingin kamu pertahankan.
        </p>
    </header>

    <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        Hapus akun
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold">Yakin ingin menghapus akunmu?</h2>
            <p class="mt-1 text-sm text-muted">
                Seluruh data akun akan dihapus permanen. Masukkan kata sandi untuk mengonfirmasi.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Kata sandi" class="sr-only" />
                <x-text-input id="password" name="password" type="password" class="w-3/4" placeholder="Kata sandi" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-danger-button>Hapus akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
