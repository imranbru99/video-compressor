@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">VideoTempo Hub centers on Video Compressor: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['video-compressor-workspace','Video Compressor Workspace','https://images.unsplash.com/photo-1432888498266-38ffec0f36d5?auto=format&fit=crop&w=1200&q=80'],
                ['video-compressor-batch','Batch Queue','https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1200&q=80'],
                ['video-compressor-presets','Presets Library','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1200&q=80'],
                ['video-compressor-export','Export Center','https://images.unsplash.com/photo-1432888498266-38ffec0f36d5?auto=format&fit=crop&w=1600&q=80'],
                ['video-compressor-analytics','Usage Analytics','https://images.unsplash.com/photo-1467232008589-9b284c57e6f8?auto=format&fit=crop&w=1400&q=80'],
                ['video-compressor-support','Guided Support','https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1400&q=80'],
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
