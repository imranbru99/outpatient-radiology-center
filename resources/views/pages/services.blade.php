@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Beamhaven provides outpatient X-ray, ultrasound, fluoroscopy, DEXA bone density, and referring-clinic portals across Metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['digital-xray','Digital X-Ray','https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80'],
                ['ultrasound','Ultrasound','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['fluoroscopy','Fluoroscopy','https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80'],
                ['dexa-bone-density','DEXA Bone Density','https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80'],
                ['walk-in-xray','Walk-In X-Ray','https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80'],
                ['portal-copies','Portal & Copies','https://images.unsplash.com/photo-1666214280557-f1b502b0c4f1?auto=format&fit=crop&w=1600&q=80'],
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
