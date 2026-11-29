@extends('layouts.app')

@section('title', 'Cohortway Group Tours')
@section('meta_description', 'Austin escorted group tours with published rosters, hotel blocks, and coach manifests — so nobody learns the itinerary from a group chat at the curb.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cohortway<br>Group Tours</h1>
        <p>Austin escorted group tours with published rosters, hotel blocks, and coach manifests — so nobody learns the itinerary from a group chat at the curb.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a group departure</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse tour packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cohortway runs national park loops, city highlight packages, student & alumni groups, faith-friendly escorted trips, corporate incentive groups, and private charter overlays from Austin.</p>
        <div class="grid-3">
            @foreach([
                ['national-park-loop','National Park Loop','Multi-day park circuits with lodging blocks.','https://images.unsplash.com/photo-1527631746610-bca00a0539c4?auto=format&fit=crop&w=1600&q=80'],
                ['city-highlights-package','City Highlights','Urban sightseeing with coach routing.','https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-incentive-group','Incentive Groups','Reward travel with cost-center tracking.','https://images.unsplash.com/photo-1504151944562-bf48072f619f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin books Cohortway</h2>
        <p class="lede">A group tour operator that treats headcounts, rooming lists, and coach seats as one ops board — not three spreadsheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Roster + rooming clarity</h3>
                <p>Names, dietary flags, and hotel blocks live on the tour job.</p>
            </div>
            <div class="panel">
                <h3>Coach & kit visibility</h3>
                <p>Radios, name badges, and seat maps decrement against departure.</p>
            </div>
            <div class="panel">
                <h3>ERP-run departures</h3>
                <p>Deposits, invoices, and guest lists share one board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cohortway ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active groups</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>4</strong> Departing this week</div>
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
