@extends('layouts.app')

@section('title', 'Beamhaven Radiology')
@section('meta_description', 'Charlotte outpatient radiology for X-ray, ultrasound, fluoro, and DEXA — rooms, film printers, and invoices in one ops stack.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Beamhaven<br>Radiology</h1>
        <p>Charlotte outpatient radiology for X-ray, ultrasound, fluoro, and DEXA — rooms, film printers, and invoices in one ops stack.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an outpatient slot</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View radiology services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Beamhaven provides outpatient X-ray, ultrasound, fluoroscopy, DEXA bone density, and referring-clinic portals across Metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['digital-xray','Digital X-Ray','Walk-in and scheduled radiography.','https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80'],
                ['ultrasound','Ultrasound','Scheduled US with honest capacity.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['dexa-bone-density','DEXA','Bone density with baseline notes.','https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte practices book Beamhaven</h2>
        <p class="lede">Fast walk-in X-ray lanes and scheduled ultrasound without hospital parking theater.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Multi-modality rooms</h3>
                <p>X-ray, US, fluoro, and DEXA share one front desk and ERP.</p>
            </div>
            <div class="panel">
                <h3>Supply visibility</h3>
                <p>Gel, film, and lead apron kits stay stocked for peak mornings.</p>
            </div>
            <div class="panel">
                <h3>Clinic report routing</h3>
                <p>Results route back to referring offices with job-level status.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Beamhaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>148</strong> Exams today</div>
                    <div class="metric"><strong>$72k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> US waitlist</div>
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
