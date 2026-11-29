@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vellora provides intake briefs, advisor-match desks, itinerary stacks, travel packet routing, lodging logistics, and travel-week support across Seattle women-owned travel corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','https://images.unsplash.com/photo-1488082567084-e0cfaa028f4e?auto=format&fit=crop&w=1600&q=80'],
                ['advisor-match-desk','Advisor Match Desk','https://images.unsplash.com/photo-1436491865332-7a61a1098800?auto=format&fit=crop&w=1600&q=80'],
                ['itinerary-stack','Itinerary Stack','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['travel-packet','Travel Packet','https://images.unsplash.com/photo-1517245386807-bb43f82c933d?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-desk','Lodging Desk','https://images.unsplash.com/photo-1542744171-b091642fac0d?auto=format&fit=crop&w=1600&q=80'],
                ['travel-week-support','Travel-Week Support','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80'],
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
