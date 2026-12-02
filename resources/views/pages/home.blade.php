@extends('layouts.app')
@section('title', 'Yarrowlane')
@section('meta_description', 'In Kathmandu, Yarrowlane runs Retail Report Generator as the daily book of the shop, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Retail</p>
<h1>Retail Report Generator</h1>
<p>In Kathmandu, Yarrowlane runs Retail Report Generator as the daily book of the shop, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Report Generator. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Report Generator</h3><p>Counter, SKU, Aisle, Taxable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Report Generator</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowlane</h3><p>Money record, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Person, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Report Generator</h3><p>Supplier, Supplier SKU, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowlane</h3><p>Entry, Time, Follow up, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-report-generator.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-report-generator.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
