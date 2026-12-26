@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Manajemen Pengguna')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Manajemen Pengguna</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Manajemen Pengguna</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant">Daftar pengguna portal beserta role dan hak aksesnya.</p>
        </div>

        @if ($users->isEmpty())
            <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-section-sm text-center">
                <p class="font-body text-body-lg text-light-on-surface-variant">Belum ada pengguna.</p>
            </div>
        @else
            <div class="rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant/70">
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Nama</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Email</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Role</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant/50">
                        @foreach ($users as $account)
                            <tr class="align-top">
                                <td class="px-gutter-md py-gutter-md">
                                    <span class="font-title text-title-md text-light-on-surface">{{ $account->name }}</span>
                                    @if ($account->is(auth()->user()))
                                        <span class="ml-gutter-xs font-body text-body-sm text-light-on-surface-variant">(Anda)</span>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $account->email }}</td>
                                <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                    @if ($account->isAdmin())
                                        <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm uppercase tracking-wide">Admin</span>
                                    @else
                                        <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-highest text-light-on-surface-variant font-label text-label-sm uppercase tracking-wide">Editor</span>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-gutter-md font-mono text-body-sm text-light-on-surface-variant whitespace-nowrap">{{ $account->created_at?->translatedFormat('d M Y') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $users->links('components.pagination') }}
        @endif
    </div>
@endsection
