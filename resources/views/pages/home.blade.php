@extends('layouts.app')

@section('title', 'Collegegate College Preparatory School')
@section('meta_description', 'Lawrenceville 9-12 college preparatory school with college prep tour, rigorous ap pathways, advising seminar block, portfolio review desk, and transcript & ceeb packet on one ERP — so transcripts, specialty schedules, and fee invoices stop living in separate inboxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Collegegate<br>College Preparatory School</h1>
        <p>Lawrenceville 9-12 college preparatory school with college prep tour, rigorous ap pathways, advising seminar block, portfolio review desk, and transcript & ceeb packet on one ERP — so transcripts, specialty schedules, and fee invoices stop living in separate inboxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule college prep tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore college preparatory school programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Collegegate offers College Prep Tour, Rigorous AP Pathways, Advising Seminar Block, Portfolio Review Desk, Ivy Track Counseling, and Transcript & CEEB Packet across Lawrenceville, Princeton, Trenton, Hamilton & Central New Jersey.</p>
        <div class="grid-3">
            @foreach([
                ['college-prep-tour','College Prep Tour','Tour with enrollment checklist.','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['rigorous-ap-pathways','Rigorous AP Pathways','Pathway mapping before schedule lock.','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['advising-seminar-block','Advising Seminar Block','Advising Seminar Block tied to one timeline.','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Hamilton families choose Collegegate</h2>
        <p class="lede">A college preparatory school that treats admissions, specialty pathways, counseling, and transcripts as one student record — not scattered portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with clear milestones</h3>
                <p>Tour RSVPs and placement reviews log next steps families see before enrollment deposits.</p>
            </div>
            <div class="panel">
                <h3>Specialty pathways aligned to schedules</h3>
                <p>Course requests and program eligibility share one calendar so counselors see conflicts early.</p>
            </div>
            <div class="panel">
                <h3>Transcripts without chase calls</h3>
                <p>Official transcript requests queue in ERP with counseling sign-off tracked.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Collegegate ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>892</strong> Enrolled students</div>
                    <div class="metric"><strong>$1.18M</strong> Fee pipeline</div>
                    <div class="metric"><strong>26</strong> Specialty seats open</div>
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
