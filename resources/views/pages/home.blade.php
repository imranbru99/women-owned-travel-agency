@extends('layouts.app')

@section('title', 'Vellora Voyage Atelier')
@section('meta_description', 'Seattle women-owned travel with itinerary boards, advisor windows, and lodging holds on one chart - not a sticky note that loses the next connection.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Vellora<br>Voyage Atelier</h1>
        <p>Seattle women-owned travel with itinerary boards, advisor windows, and lodging holds on one chart - not a sticky note that loses the next connection.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a voyage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse atelier services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vellora provides intake briefs, advisor-match desks, itinerary stacks, travel packet routing, lodging logistics, and travel-week support across Seattle women-owned travel corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Destinations and pace first.','https://images.unsplash.com/photo-1488082567084-e0cfaa028f4e?auto=format&fit=crop&w=1600&q=80'],
                ['advisor-match-desk','Advisor Match Desk','Protocol notes before tickets.','https://images.unsplash.com/photo-1436491865332-7a61a1098800?auto=format&fit=crop&w=1600&q=80'],
                ['itinerary-stack','Itinerary Stack','Days through last arrival close.','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Seattle travelers choose Vellora</h2>
        <p class="lede">A women-owned travel desk that treats intake briefs, advisor desks, and itinerary logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Itinerary boards that stick</h3>
                <p>Advisor notes and arrival windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Advisor windows that do not drift</h3>
                <p>Travel holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run voyage ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Vellora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Voyages in pipeline</div>
                    <div class="metric"><strong>$980k</strong> Booking pipeline</div>
                    <div class="metric"><strong>14</strong> Open intake slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
