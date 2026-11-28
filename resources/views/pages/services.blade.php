@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakledger delivers comprehensive financial plans, investment policy reviews, retirement income maps, business-owner planning, education funding strategies, and annual progress reviews across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-financial-plan','Comprehensive Financial Plan','https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1600&q=80'],
                ['investment-policy-review','Investment Policy Review','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['retirement-income-map','Retirement Income Map','https://images.unsplash.com/photo-1579621970795-87facc2f976d?auto=format&fit=crop&w=1600&q=80'],
                ['business-owner-planning','Business Owner Planning','https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?auto=format&fit=crop&w=1600&q=80'],
                ['education-funding-strategy','Education Funding Strategy','https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1600&q=80'],
                ['annual-progress-review','Annual Progress Review','https://images.unsplash.com/photo-1553729459-efe14ef6055d?auto=format&fit=crop&w=1600&q=80'],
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
