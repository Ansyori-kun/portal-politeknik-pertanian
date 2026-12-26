@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('header_title', 'Kelola Pengumuman')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Modul Pengumuman</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Kelola Pengumuman</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant">Daftar pengumuman resmi kampus yang tersimpan di portal.</p>
        </div>

        @if ($announcements->isEmpty())
            <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-section-sm text-center">
                <p class="font-body text-body-lg text-light-on-surface-variant">Belum ada pengumuman.</p>
            </div>
        @else
            <div class="rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant/70">
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Judul</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Kategori</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Penulis</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">Tanggal Terbit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant/50">
                        @foreach ($announcements as $announcement)
                            <tr class="align-top">
                                <td class="px-gutter-md py-gutter-md min-w-64">
                                    <span class="block font-title text-title-md text-light-on-surface">{{ $announcement->title }}</span>
                                    <span class="block font-mono text-body-sm text-light-on-surface-variant">{{ $announcement->slug }}</span>
                                </td>
                                <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $announcement->category }}</td>
                                <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                    @if ($announcement->status === \App\Models\Announcement::STATUS_PUBLISHED)
                                        <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Terbit</span>
                                    @else
                                        <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-highest text-light-on-surface-variant font-label text-label-sm">Draf</span>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $announcement->user?->name ?? '—' }}</td>
                                <td class="px-gutter-md py-gutter-md font-mono text-body-sm text-light-on-surface-variant whitespace-nowrap">{{ $announcement->published_at?->translatedFormat('d M Y') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $announcements->links('components.pagination') }}
        @endif
    </div>
@endsection
