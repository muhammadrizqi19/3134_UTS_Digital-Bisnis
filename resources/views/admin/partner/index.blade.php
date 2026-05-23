@extends('layouts.admin', ['title' => 'Kelola Partner'])

@section('content')
<div class="mb-10">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Kelola Partner</h1>
            <p class="mt-2 text-slate-500">Tambahkan, edit, dan hapus partner.</p>
        </div>
        <form action="{{ route('admin.partners.index') }}" method="GET" class="flex w-full max-w-md items-center gap-3">
            <label for="search" class="sr-only">Cari partner</label>
            <input id="search" name="search" type="search" value="{{ $search ?? '' }}"
                class="w-full rounded-3xl border border-slate-200 bg-white px-5 py-3 text-sm text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                placeholder="Cari partner...">
            <button type="submit"
                class="rounded-3xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-700">
                Cari
            </button>
        </form>
    </div>
</div>
@if(session('success'))
    <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-6 py-4 text-emerald-700">
        {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 px-6 py-4 text-rose-700">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="grid gap-8 xl:grid-cols-[360px_1fr]">
    <section class="rounded-[2.5rem] border border-slate-100 bg-white p-8 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Form Tambah Partner</h2>
        <p class="mt-2 text-sm text-slate-500">Tambahkan partner baru dengan nama dan logo.</p>
        <form action="{{ route('admin.partners.store') }}" method="POST" class="mt-8 space-y-6">
            @csrf
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nama Partner</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                    placeholder="Contoh: Partner A" required>
            </div>
            <div>
                <label for="logo_url" class="mb-2 block text-sm font-semibold text-slate-700">URL Logo Partner</label>
                <input id="logo_url" name="logo_url" type="url" value="{{ old('logo_url') }}"
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                    placeholder="https://example.com/logo.png" required>
            </div>
            <button type="submit"
                class="inline-flex w-full items-center justify-center rounded-3xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700">
                Tambah Partner
            </button>
        </form>
    </section>
    <section class="overflow-hidden rounded-[2.5rem] border border-slate-100 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-8 py-6 bg-slate-50">
            <h2 class="text-xl font-bold text-slate-900">Daftar Partner</h2>
            <p class="mt-1 text-sm text-slate-500">Menampilkan semua partner yang terdaftar.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-widest">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Logo</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Dibuat</th>
                        <th class="px-6 py-4">Diubah</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-t border-slate-100">
                    @forelse($partners as $partner)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-5 font-semibold text-slate-700">{{ $partner->id }}</td>
                            <td class="px-6 py-5">
                                <img src="{{ $partner->logo_url ?: 'https://via.placeholder.com/48x48?text=Logo' }}"
                                    alt="Logo {{ $partner->name }}"
                                    class="h-12 w-12 rounded-xl object-cover">
                            </td>
                            <td class="px-6 py-5 text-slate-700">{{ $partner->name }}</td>
                            <td class="px-6 py-5 text-slate-500">{{ $partner->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-5 text-slate-500">{{ $partner->updated_at->format('d M Y') }}</td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap gap-2">
                                    <button type="button"
                                        data-id="{{ $partner->id }}"
                                        data-name="{{ $partner->name }}"
                                        data-logo-url="{{ $partner->logo_url }}"
                                        class="edit-partner-btn inline-flex items-center gap-2 rounded-2xl border border-indigo-100 bg-indigo-50 px-4 py-2 text-indigo-700 transition hover:bg-indigo-600 hover:text-white">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Hapus partner ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-2xl bg-rose-50 px-4 py-2 text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada partner.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-6">
    <div class="w-full max-w-2xl overflow-hidden rounded-[2rem] bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-8 py-6">
            <div>
                <h3 class="text-2xl font-bold text-slate-900">Edit Partner</h3>
                <p class="mt-1 text-sm text-slate-500">Ubah informasi partner lalu simpan.</p>
            </div>
            <button type="button" id="editModalClose" class="rounded-full bg-slate-100 px-4 py-2 text-slate-600 transition hover:bg-slate-200">Tutup</button>
        </div>
        <form id="editPartnerForm" method="POST" class="space-y-6 px-8 py-8">
            @csrf
            @method('PATCH')
            <div>
                <label for="editPartnerName" class="mb-2 block text-sm font-semibold text-slate-700">Nama Partner</label>
                <input id="editPartnerName" name="name" type="text" required
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition">
            </div>
            <div>
                <label for="editPartnerLogoUrl" class="mb-2 block text-sm font-semibold text-slate-700">URL Logo Partner</label>
                <input id="editPartnerLogoUrl" name="logo_url" type="url" required
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition">
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button type="button" id="editModalCloseAction"
                    class="inline-flex justify-center rounded-3xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Batal</button>
                <button type="submit"
                    class="inline-flex justify-center rounded-3xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-indigo-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.edit-partner-btn');
        const modal = document.getElementById('editModal');
        const closeButtons = [document.getElementById('editModalClose'), document.getElementById('editModalCloseAction')];
        const editForm = document.getElementById('editPartnerForm');
        const editName = document.getElementById('editPartnerName');
        const editLogoUrl = document.getElementById('editPartnerLogoUrl');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const partnerId = this.dataset.id;
                const partnerName = this.dataset.name;
                const partnerLogoUrl = this.dataset.logoUrl;
                editForm.action = `${window.location.pathname}/${partnerId}`;
                editName.value = partnerName;
                editLogoUrl.value = partnerLogoUrl || '';
                modal.classList.remove('hidden');
            });
        });

        closeButtons.forEach(button => {
            button.addEventListener('click', () => modal.classList.add('hidden'));
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
</script>
@endsection
