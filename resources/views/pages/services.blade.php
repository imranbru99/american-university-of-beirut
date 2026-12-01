@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Beirutspan offers Mediterranean Skills Diagnostic, Applied Methods Coaching, Regional Source Review Block, Bliss Street Lab Studio, Graduate Levant Cohort, and Faculty Progress Review across Beirut, Ras Beirut, Jounieh, Bekaa Valley & Greater Lebanon.</p>
        <div class="grid-3">
            @foreach([
                ['mediterranean-skills-diagnostic','Mediterranean Skills Diagnostic','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
                ['applied-methods-coaching','Applied Methods Coaching','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['regional-source-review-block','Regional Source Review Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['bliss-street-lab-studio','Bliss Street Lab Studio','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-levant-cohort','Graduate Levant Cohort','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
