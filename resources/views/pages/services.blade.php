@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nadarlane offers Multidisciplinary Skills Diagnostic, Applied Sciences Coaching, Research Survey Review Block, NH91 Lab Studio, Graduate Sciences Cohort, and Mentor Progress Review across Greater Noida, Noida, Delhi NCR, Ghaziabad & Western UP.</p>
        <div class="grid-3">
            @foreach([
                ['multidisciplinary-skills-diagnostic','Multidisciplinary Skills Diagnostic','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['applied-sciences-coaching','Applied Sciences Coaching','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['research-survey-review-block','Research Survey Review Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['nh91-lab-studio','NH91 Lab Studio','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-sciences-cohort','Graduate Sciences Cohort','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-progress-review','Mentor Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
