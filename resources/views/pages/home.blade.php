@extends('layouts.app')
@section('title', 'Swiftfield')
@section('meta_description', 'Swiftfield keeps Professional Timesheet on one screen so a professional services team in Lagos can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Professional services</p>
<h1>Professional Timesheet</h1>
<p>Swiftfield keeps Professional Timesheet on one screen so a professional services team in Lagos can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftfield keeps</h2>
<p class="lede">These six books are the operating record for Professional Timesheet. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Timesheet</h3><p>Matter, Opened, Hours, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Timesheet</h3><p>Account, Contact, Owner, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftfield</h3><p>Payer, Issued, Chase on, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Role title, Hourly rate, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Timesheet</h3><p>Item, Pack quantity, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftfield</h3><p>Owner, What happened, Severity, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-timesheet.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-timesheet.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
