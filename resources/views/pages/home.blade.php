@extends('layouts.app')
@section('title', 'Pebblelane')
@section('meta_description', 'In Bangkok, Pebblelane runs Tax Tracker Retail as the daily book of the shop, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Retail</p>
<h1>Tax Tracker Retail</h1>
<p>In Bangkok, Pebblelane runs Tax Tracker Retail as the daily book of the shop, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebblelane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebblelane keeps</h2>
<p class="lede">These six books are the operating record for Tax Tracker Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tax Tracker Retail</h3><p>Counter, SKU, Aisle, Sold on</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tax Tracker Retail</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebblelane</h3><p>Money record, Payer, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Person, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tax Tracker Retail</h3><p>Supplier, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebblelane</h3><p>Entry, Time, Location, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebblelane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@tax-tracker-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@tax-tracker-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
