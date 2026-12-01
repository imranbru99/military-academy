@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Honorcrest offers Academy Admissions, Leadership Degree Tracks, Field Training Labs, Commissioning Board Desk, Campus Housing & Registrar, and Continuing Officer Education pathways across Colorado Springs, Fountain, Manitou Springs, Monument & Pikes Peak Region.</p>
        <div class="grid-3">
            @foreach([
                ['academy-admissions','Academy Admissions','https://images.unsplash.com/photo-1527611623454-985c9431d778?auto=format&fit=crop&w=1600&q=80'],
                ['leadership-degree-tracks','Leadership Degree Tracks','https://images.unsplash.com/photo-1517836352293-5b6e7c8b7d9f?auto=format&fit=crop&w=1600&q=80'],
                ['field-training-labs','Field Training Labs','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['commissioning-board-desk','Commissioning Board Desk','https://images.unsplash.com/photo-1563986768605-322135985e30?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1573497016921-83acd2bc2f3b?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-officer-education','Continuing Officer Education','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
