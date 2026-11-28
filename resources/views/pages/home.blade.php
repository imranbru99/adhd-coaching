@extends('layouts.app')

@section('title', 'Focusgrove Coaching')
@section('meta_description', 'ADHD coaching with body-doubling, weekly planning, and accountability that survives messy Mondays — sessions and tools tracked from intake to steady systems.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Focusgrove<br>Coaching</h1>
        <p>ADHD coaching with body-doubling, weekly planning, and accountability that survives messy Mondays — sessions and tools tracked from intake to steady systems.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start an ADHD coaching intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See coaching programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Focusgrove offers ADHD intake mapping, weekly planning coaching, body-doubling labs, teen academic systems, workplace focus plans, and accountability check-ins across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['adhd-intake-mapping','ADHD Intake Mapping','Friction audit and first-system blueprint.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['weekly-planning-coaching','Weekly Planning Coaching','Rituals that survive messy Mondays.','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['body-doubling-lab','Body-Doubling Lab','Parallel work to beat initiation friction.','https://images.unsplash.com/photo-1484480974693-6ca0a06fb63f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why clients choose Focusgrove</h2>
        <p class="lede">Coaching that builds external scaffolding — calendars, cues, and accountability — instead of willpower sermons.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Systems over pep talks</h3>
                <p>We design cues and environments that catch attention where it actually lives.</p>
            </div>
            <div class="panel">
                <h3>Body-doubling options</h3>
                <p>Parallel work sessions reduce initiation friction for deep tasks.</p>
            </div>
            <div class="panel">
                <h3>ERP-run coaching</h3>
                <p>Sessions, toolkits, invoices, and check-ins stay on one client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Focusgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Active clients</div>
                    <div class="metric"><strong>$88k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Body-double slots</div>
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
