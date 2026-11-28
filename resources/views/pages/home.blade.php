@extends('layouts.app')

@section('title', 'Stitchpress Studio')
@section('meta_description', 'Charlotte embroidery and screen print with digitizing on file, thread maps, and ERP-tracked blank stock — so teams get matching reorders, not guesswork.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stitchpress<br>Studio</h1>
        <p>Charlotte embroidery and screen print with digitizing on file, thread maps, and ERP-tracked blank stock — so teams get matching reorders, not guesswork.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a decorate quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse decoration services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stitchpress offers digitizing, left-chest embroidery, screen print, hat runs, sample stitch-outs, and team reorders across the metro Carolinas.</p>
        <div class="grid-3">
            @foreach([
                ['embroidery','Embroidery','Thread maps on the order.','https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1600&q=80'],
                ['screen-print','Screen Print','Cure notes before press.','https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1600&q=80'],
                ['digitizing','Digitizing','Saved for reorders.','https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte teams choose Stitchpress</h2>
        <p class="lede">A decoration shop that treats digitizing, thread lots, and blank inventory as one order — not a flash drive in a drawer.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Digitizing on file</h3>
                <p>Stitch-outs stay attached for cheaper reorders.</p>
            </div>
            <div class="panel">
                <h3>Blank stock truth</h3>
                <p>Garment sizes and colors stay inventory-visible.</p>
            </div>
            <div class="panel">
                <h3>ERP-run presses</h3>
                <p>Estimates, hoop slots, and invoices share one record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stitchpress ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>29</strong> Open jobs</div>
                    <div class="metric"><strong>$41k</strong> Pipeline</div>
                    <div class="metric"><strong>480</strong> Blank units</div>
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
