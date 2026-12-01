@extends('layouts.app')

@section('title', 'Denah Kavling')

@section('content')
<h1 class="ui-title">Denah Kavling</h1>
<p class="ui-subtitle mt-1">Klik kavling untuk melihat detail dan harga.</p>

<div class="mt-6 flex flex-wrap gap-6 text-sm text-muted">
    <span class="flex items-center gap-2"><i class="inline-block size-3 rounded-sm border border-line bg-emerald-100"></i> Tersedia</span>
    <span class="flex items-center gap-2"><i class="inline-block size-3 rounded-sm border border-line bg-amber-100"></i> Dipesan</span>
    <span class="flex items-center gap-2"><i class="inline-block size-3 rounded-sm border border-line bg-rose-100"></i> Terjual</span>
</div>

@foreach ($kavlingsByBlok as $blok => $kavlings)
    <section class="mt-8">
        <h2 class="mb-3 text-lg font-bold">Blok {{ $blok }}</h2>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 md:grid-cols-6">
            @foreach ($kavlings as $kavling)
                <a href="{{ route('pembeli.kavlings.show', $kavling) }}"
                    class="ui-card p-4 text-sm hover:border-brand {{ $warna[$kavling->status] }}">
                    <span class="font-bold">{{ $kavling->kode }}</span>
                    <span class="mt-1 block text-muted">{{ $kavling->luas_m2 }} m²</span>
                    <span class="block"><x-rupiah :value="$kavling->harga" /></span>
                    <span class="mt-2 block text-xs capitalize text-muted">{{ $kavling->status }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endforeach
@endsection
