@extends('layouts.app')

@section('title', 'VideoTempo Hub')
@section('meta_description', 'Run Video Compressor on a calm visual stage — upload or enter inputs, preview results, export cleanly — while ops track usage in Filament.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner tool-hero-grid">
        <div>
            <h1>VideoTempo<br>Hub</h1>
            <p>Run Video Compressor on a calm visual stage — upload or enter inputs, preview results, export cleanly — while ops track usage in Filament.</p>
            <div class="hero-ctas">
                <a class="btn btn-primary" href="{{ route('workspace') }}">Open Video Compressor</a>
                <a class="btn btn-ghost" href="{{ url('/admin') }}">View admin overview</a>
            </div>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1432888498266-38ffec0f36d5?auto=format&fit=crop&w=1600&q=80" alt="Video Compressor visual screen" style="width:100%;height:100%;min-height:280px;object-fit:cover;border-radius:22px;box-shadow:0 20px 50px rgba(0,0,0,.18)">
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Better visual tools screen</h2>
        <p class="lede">A simple operator UI for Video Compressor — status, presets, preview, and export in one composition.</p>
        
<div class="tool-shell" x-data="toolWorkspace()" x-init="boot()">
    <div class="tool-rail">
        <ol><li class="tool-step" data-step="1"><span>1</span>Add your Video Compressor inputs</li><li class="tool-step" data-step="2"><span>2</span>Preview on the visual stage</li><li class="tool-step" data-step="3"><span>3</span>Tune presets</li><li class="tool-step" data-step="4"><span>4</span>Export or share</li></ol>
        <div class="tool-meta">
            <div><span>Status</span><strong x-text="status">Idle</strong></div>
            <div><span>Preset</span><strong x-text="preset">Balanced</strong></div>
        </div>
    </div>
    <div class="tool-stage">
        <header class="tool-stage-head">
            <h3>Video Compressor</h3>
            <p>Visual workspace — preview state before you export.</p>
        </header>
        
        <div class="dropzone" x-on:click="$refs.file.click()" x-on:dragover.prevent x-on:drop.prevent="files = [...($event.dataTransfer.files||[])]; status='Ready to process'">
            <strong>Drop files for Video Compressor</strong>
            <p>or click to browse — demo mode stays on-device</p>
            <input type="file" x-ref="file" multiple class="sr-only" x-on:change="files = [...$event.target.files]; status='Ready to process'">
        </div>
        <ul class="file-list" x-show="files.length"><template x-for="f in files" :key="f.name"><li x-text="f.name + ' · ' + Math.round(f.size/1024) + ' KB'"></li></template></ul>
        
        <div class="tool-actions">
            <button type="button" class="btn btn-ghost" x-on:click="preset = ['Balanced','Fast','Quality'][Math.floor(Math.random()*3)]">Cycle preset</button>
            <button type="button" class="btn btn-primary" x-on:click="runTool()">Run Video Compressor</button>
        </div>
        <p class="tool-note">Demo UI for portfolio & local install. Wire queue workers / APIs for production processing.</p>
    </div>
</div>

    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Product modules</h2>
        <p class="lede">VideoTempo Hub centers on Video Compressor: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['video-compressor-workspace','Video Compressor Workspace','Primary visual tool screen with guided steps.','https://images.unsplash.com/photo-1432888498266-38ffec0f36d5?auto=format&fit=crop&w=1200&q=80'],
                ['video-compressor-batch','Batch Queue','Stack multiple jobs and watch progress.','https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1200&q=80'],
                ['video-compressor-presets','Presets Library','Saved defaults for repeatable outcomes.','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why teams pick VideoTempo for Video Compressor</h2>
        <p class="lede">Most video compressor pages are a bare form. VideoTempo ships a product screen, admin overview, and install path you can demo tomorrow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Visual tool screen</h3>
                <p>Purpose-built UI for Video Compressor, not a generic contact form.</p>
            </div>
            <div class="panel">
                <h3>Premium admin overview</h3>
                <p>KPIs, jobs, invoices, and settings in Filament.</p>
            </div>
            <div class="panel">
                <h3>Install in minutes</h3>
                <p>Composer, migrate --seed, and a documented demo login.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Premium admin dashboard overview</h2>
        <p class="lede">Filament command center for VideoTempo — runs, revenue pipeline, tickets, customers, and AI Studio.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>304</strong> Tool runs (30d)</div>
                    <div class="metric"><strong>$51k</strong> Pipeline value</div>
                    <div class="metric"><strong>38</strong> Open support tickets</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
                <p class="admin-preview-note">Demo login: admin@example.com / password → /admin</p>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Overview modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Usage KPI overview</li>
                    <li>Customers & Video Compressor jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments & AI Studio</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Install tips, UI notes, and ops lessons for Video Compressor.</p>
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
