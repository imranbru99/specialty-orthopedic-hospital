@extends('layouts.app')

@section('title', 'Jointmere Orthopedic Hospital')
@section('meta_description', 'Scottsdale specialty ortho hospital for joint replacement, spine, sports trauma, and rehab — implant trays and PT plans share one case board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Jointmere<br>Orthopedic Hospital</h1>
        <p>Scottsdale specialty ortho hospital for joint replacement, spine, sports trauma, and rehab — implant trays and PT plans share one case board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an ortho consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View orthopedic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jointmere offers joint replacement, spine surgery, sports medicine procedures, fracture care, outpatient rehab, and orthopedic imaging across Scottsdale and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['joint-replacement','Joint Replacement','Hip and knee pathways with implant lots.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['sports-medicine-surgery','Sports Medicine Surgery','ACL and shoulder repairs for athletes.','https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1600&q=80'],
                ['outpatient-rehab','Outpatient Rehab','PT milestones on the same case board.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why East Valley athletes and joints choose Jointmere</h2>
        <p class="lede">A focused orthopedic hospital where implant lots, OR preference cards, and rehab milestones sit on one pipeline — not scattered across clinics.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Implant lot discipline</h3>
                <p>Knee, hip, and spine implants are verified before wheels-in.</p>
            </div>
            <div class="panel">
                <h3>Sports-to-rehab path</h3>
                <p>Trauma cases hand off to PT with milestone dates already on the job.</p>
            </div>
            <div class="panel">
                <h3>ERP case boards</h3>
                <p>Consults, OR blocks, and DME orders stay attached to one patient journey.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Jointmere ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> OR cases</div>
                    <div class="metric"><strong>$890k</strong> Implant pipeline</div>
                    <div class="metric"><strong>124</strong> PT active</div>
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
