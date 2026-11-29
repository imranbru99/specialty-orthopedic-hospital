@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jointmere offers joint replacement, spine surgery, sports medicine procedures, fracture care, outpatient rehab, and orthopedic imaging across Scottsdale and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['joint-replacement','Joint Replacement','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['spine-surgery','Spine Surgery','https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1600&q=80'],
                ['sports-medicine-surgery','Sports Medicine Surgery','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['fracture-care','Fracture Care','https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80'],
                ['outpatient-rehab','Outpatient Rehab','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
                ['ortho-imaging','Ortho Imaging','https://images.unsplash.com/photo-1581595220892-b0739db3ea0d?auto=format&fit=crop&w=1600&q=80'],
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
