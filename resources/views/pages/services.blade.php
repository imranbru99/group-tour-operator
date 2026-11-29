@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cohortway runs national park loops, city highlight packages, student & alumni groups, faith-friendly escorted trips, corporate incentive groups, and private charter overlays from Austin.</p>
        <div class="grid-3">
            @foreach([
                ['national-park-loop','National Park Loop','https://images.unsplash.com/photo-1527631746610-bca00a0539c4?auto=format&fit=crop&w=1600&q=80'],
                ['city-highlights-package','City Highlights Package','https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?auto=format&fit=crop&w=1600&q=80'],
                ['student-alumni-group','Student / Alumni Group','https://images.unsplash.com/photo-1504151944562-bf48072f619f?auto=format&fit=crop&w=1600&q=80'],
                ['faith-friendly-escorted','Faith-Friendly Escorted','https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-incentive-group','Corporate Incentive Group','https://images.unsplash.com/photo-1475688621402-4257f608d4db?auto=format&fit=crop&w=1600&q=80'],
                ['private-charter-overlay','Private Charter Overlay','https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1600&q=80'],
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
