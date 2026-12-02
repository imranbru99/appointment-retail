@extends('layouts.app')
@section('title', 'Fieldworks')
@section('meta_description', 'In Santiago, Fieldworks runs Appointment Retail as the daily book of the shop, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Retail</p>
<h1>Appointment Retail</h1>
<p>In Santiago, Fieldworks runs Appointment Retail as the daily book of the shop, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldworks keeps</h2>
<p class="lede">These six books are the operating record for Appointment Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Appointment Retail</h3><p>Visit, Booked for, Minutes, Visit state</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Appointment Retail</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldworks</h3><p>Money record, Issued, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Person, Shift, Phone, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Appointment Retail</h3><p>Supplier, Supplier SKU, Lead days, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldworks</h3><p>Entry, Time, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@appointment-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@appointment-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
