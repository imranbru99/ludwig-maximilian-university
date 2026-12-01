@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Munichridge offers Scholar Skills Diagnostic, STEM Methods Coaching, Citation Review Block, Maxvorstadt Lab Studio, Bavaria Research Cohort, and Faculty Progress Review across Munich, Garching, Freising, Starnberg & Bavaria Metro.</p>
        <div class="grid-3">
            @foreach([
                ['scholar-skills-diagnostic','Scholar Skills Diagnostic','https://images.unsplash.com/photo-1464141244091-5749f54721c8?auto=format&fit=crop&w=1600&q=80'],
                ['stem-methods-coaching','STEM Methods Coaching','https://images.unsplash.com/photo-1521737710464-8b9f486343f4?auto=format&fit=crop&w=1600&q=80'],
                ['citation-review-block','Citation Review Block','https://images.unsplash.com/photo-1516321490635-4b56d5ebf1c5?auto=format&fit=crop&w=1600&q=80'],
                ['maxvorstadt-lab-studio','Maxvorstadt Lab Studio','https://images.unsplash.com/photo-1535955493602-81f814ecf10e?auto=format&fit=crop&w=1600&q=80'],
                ['bavaria-research-cohort','Bavaria Research Cohort','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1581092910564-313c66b8cd17?auto=format&fit=crop&w=1600&q=80'],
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
