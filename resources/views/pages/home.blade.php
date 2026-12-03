@extends('layouts.app')
@section('title', 'Pioneerpost')
@section('meta_description', 'For agriculture in Dublin, Pioneerpost uses Client Portal Farm instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Agriculture</p>
<h1>Client Portal Farm</h1>
<p>For agriculture in Dublin, Pioneerpost uses Client Portal Farm instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerpost keeps</h2>
<p class="lede">These six books are the operating record for Client Portal Farm. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Portal Farm</h3><p>Field, Crop or herd, Irrigated, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Portal Farm</h3><p>Account, Contact, Credit ok, Approved</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerpost</h3><p>Money record, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Person, Shift, Hourly rate, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Portal Farm</h3><p>Supplier, Supplier SKU, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerpost</h3><p>Entry, Time, Follow up, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-portal-farm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-portal-farm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
