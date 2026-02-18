@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="home-hero">
    <div class="home-container">
        <span class="home-badge">AI Track</span>
        <h1 class="home-title">Welcome to Our Website</h1>
        <p class="home-subtitle">This page is being tracked — page time, clicks & search. Your journey helps us improve.</p>

        <div class="home-actions">
            <a href="/leads" class="home-btn-primary">Leads Dashboard →</a>
            <a href="/products" class="home-link-tracked track-click" data-value="Products Page">
                View Products <span class="home-link-hint">(Tracked)</span>
            </a>
        </div>

        <div class="home-search-box">
            <label class="home-search-label">Try search (tracked)</label>
            <input type="text"
                   placeholder="Search products..."
                   class="home-search-input track-search"
                   data-type="product-search">
        </div>
    </div>
</div>
@endsection
