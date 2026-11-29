@extends('layouts.app')

@section('title', 'Gatherfold Kin Lodge')
@section('meta_description', 'Bend multi-gen family retreats with kin boards, cabin-suite windows, and circle holds on one chart - not a flyer that loses the next age-band wing.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Gatherfold<br>Kin Lodge</h1>
        <p>Bend multi-gen family retreats with kin boards, cabin-suite windows, and circle holds on one chart - not a flyer that loses the next age-band wing.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan kin retreat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse kin services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gatherfold provides intake briefs, kin-match desks, family itinerary stacks, cabin lodging logistics, circle packet routing, and retreat-week support across Bend multi-generational family retreat corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Kin and cabin first.','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80'],
                ['kin-match-desk','Kin Match Desk','Kin notes before deposits.','https://images.unsplash.com/photo-1433086966358-54859d0ed716?auto=format&fit=crop&w=1600&q=80'],
                ['family-itinerary','Family Itinerary','Days through last checkout close.','https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Bend travelers choose Gatherfold</h2>
        <p class="lede">A multi-gen family retreat desk that treats intake briefs, cabin desks, and kin lodging as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Kin boards that stick</h3>
                <p>Cabin notes and circle windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Cabin windows that do not drift</h3>
                <p>Retreat holds sit beside age-band maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run multi-gen family retreat ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Gatherfold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>25</strong> Kin stays in pipeline</div>
                    <div class="metric"><strong>$1.1M</strong> Booking pipeline</div>
                    <div class="metric"><strong>16</strong> Open intake slots</div>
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
