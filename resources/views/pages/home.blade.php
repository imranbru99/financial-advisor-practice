@extends('layouts.app')

@section('title', 'Oakledger Advisors')
@section('meta_description', 'Twin Cities financial planning with written goals, tax-aware cash-flow maps, and portfolio reviews that explain why — not just what — every holding is doing in your plan.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oakledger<br>Advisors</h1>
        <p>Twin Cities financial planning with written goals, tax-aware cash-flow maps, and portfolio reviews that explain why — not just what — every holding is doing in your plan.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a planning intro</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View advisory services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakledger delivers comprehensive financial plans, investment policy reviews, retirement income maps, business-owner planning, education funding strategies, and annual progress reviews across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-financial-plan','Comprehensive Financial Plan','Written goals and cash-flow priorities.','https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1600&q=80'],
                ['investment-policy-review','Investment Policy Review','Allocation rules in plain language.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['retirement-income-map','Retirement Income Map','Withdrawal sequencing with clear assumptions.','https://images.unsplash.com/photo-1579621970795-87facc2f976d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why clients choose Oakledger</h2>
        <p class="lede">Planning conversations that put cash flow and goals ahead of product pitch decks.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Goals before tickers</h3>
                <p>We write what money must do before we debate funds.</p>
            </div>
            <div class="panel">
                <h3>Tax-aware habits</h3>
                <p>Contributions, withdrawals, and account location get equal airtime.</p>
            </div>
            <div class="panel">
                <h3>ERP-run households</h3>
                <p>Plans, reviews, and follow-ups stay on one household record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oakledger ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>94</strong> Households</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> Reviews due</div>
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
