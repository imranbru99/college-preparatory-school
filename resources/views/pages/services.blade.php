@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Collegegate offers College Prep Tour, Rigorous AP Pathways, Advising Seminar Block, Portfolio Review Desk, Ivy Track Counseling, and Transcript & CEEB Packet across Lawrenceville, Princeton, Trenton, Hamilton & Central New Jersey.</p>
        <div class="grid-3">
            @foreach([
                ['college-prep-tour','College Prep Tour','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['rigorous-ap-pathways','Rigorous AP Pathways','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['advising-seminar-block','Advising Seminar Block','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['portfolio-review-desk','Portfolio Review Desk','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['ivy-track-counseling','Ivy Track Counseling','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['transcript-ceeb-packet','Transcript & CEEB Packet','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
