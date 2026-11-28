@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Focusgrove offers ADHD intake mapping, weekly planning coaching, body-doubling labs, teen academic systems, workplace focus plans, and accountability check-ins across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['adhd-intake-mapping','ADHD Intake Mapping','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['weekly-planning-coaching','Weekly Planning Coaching','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['body-doubling-lab','Body-Doubling Lab','https://images.unsplash.com/photo-1484480974693-6ca0a06fb63f?auto=format&fit=crop&w=1600&q=80'],
                ['teen-academic-systems','Teen Academic Systems','https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1600&q=80'],
                ['workplace-focus-plan','Workplace Focus Plan','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['accountability-checkin','Accountability Check-In','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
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
