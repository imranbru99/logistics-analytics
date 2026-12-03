@extends('layouts.app')
@section('title', 'Quietline')
@section('meta_description', 'Logistics Analytics is the operating desk Quietline uses in Colombo for transport work: customers, stock, money, and the people on the fleet.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Transport</p>
<h1>Logistics Analytics</h1>
<p>Logistics Analytics is the operating desk Quietline uses in Colombo for transport work: customers, stock, money, and the people on the fleet.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietline keeps</h2>
<p class="lede">These six books are the operating record for Logistics Analytics. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Logistics Analytics</h3><p>Unit, Plate, Delivered, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Logistics Analytics</h3><p>Account, Contact, Credit ok, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietline</h3><p>Money record, Payer, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Person, Role title, Shift, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Logistics Analytics</h3><p>Supplier, Item, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietline</h3><p>Entry, Happened, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@logistics-analytics.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@logistics-analytics.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
