@extends('layouts.app')

@section('title', 'Peaklatch Roofing')
@section('meta_description', 'Steep-slope asphalt, metal, and storm repair for Front Range homes — photo scopes, ice-dam details, and ERP-tracked materials from tear-off to final drip edge.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Peaklatch<br>Roofing</h1>
        <p>Steep-slope asphalt, metal, and storm repair for Front Range homes — photo scopes, ice-dam details, and ERP-tracked materials from tear-off to final drip edge.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a roof inspection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View roofing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peaklatch handles roof inspections, asphalt shingle replacement, standing-seam metal, storm repairs, ventilation upgrades, and gutter coordination across the southern Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['roof-inspection','Roof Inspection','Photo scopes with repair vs replace notes.','https://images.unsplash.com/photo-1632778149955-e80f8ceca2e8?auto=format&fit=crop&w=1600&q=80'],
                ['asphalt-shingle-roof','Asphalt Shingle Roof','Tear-off installs with ice-dam protection.','https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80'],
                ['storm-repair','Storm Repair','Hail and wind repairs with claims photos.','https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why homeowners choose Peaklatch</h2>
        <p class="lede">Colorado Springs crews who treat ventilation, ice-dam edges, and storm photo sets as seriously as shingle color.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Storm-ready scopes</h3>
                <p>Hail and wind damage documented for insurers with clear replace vs repair notes.</p>
            </div>
            <div class="panel">
                <h3>Altitude details</h3>
                <p>Ice-dam membranes and ventilation planned for Front Range winters.</p>
            </div>
            <div class="panel">
                <h3>ERP-run roofs</h3>
                <p>Material drops, crew days, and warranties live on one job record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Peaklatch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Active roofs</div>
                    <div class="metric"><strong>$286k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Bundle lots</div>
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
