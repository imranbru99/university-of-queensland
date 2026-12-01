@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Qldharbor offers Marine Skills Diagnostic, Applied Science Coaching, Field Notes Review Block, Coastal Lab Studio, Harbor Research Cohort, and Faculty Progress Review across Brisbane, Gold Coast, Ipswich, Logan & South East Queensland.</p>
        <div class="grid-3">
            @foreach([
                ['marine-skills-diagnostic','Marine Skills Diagnostic','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80'],
                ['applied-science-coaching','Applied Science Coaching','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['field-notes-review-block','Field Notes Review Block','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['coastal-lab-studio','Coastal Lab Studio','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
                ['harbor-research-cohort','Harbor Research Cohort','https://images.unsplash.com/photo-1581092910564-313c66b8cd17?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1535955493602-81f814ecf10e?auto=format&fit=crop&w=1600&q=80'],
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
