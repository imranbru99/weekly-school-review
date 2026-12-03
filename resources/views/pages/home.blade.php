@extends('layouts.app')
@section('title', 'Pioneerroom')
@section('meta_description', 'In Mumbai, Pioneerroom runs Weekly School Review as the daily book of the campus, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Education</p>
<h1>Weekly School Review</h1>
<p>In Mumbai, Pioneerroom runs Weekly School Review as the daily book of the campus, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerroom keeps</h2>
<p class="lede">These six books are the operating record for Weekly School Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly School Review</h3><p>Learner code, Course, Session date, Present</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly School Review</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerroom</h3><p>Currency, Late fee, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Station, Badge, Emergency contact, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly School Review</h3><p>Ships from, Pack quantity, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerroom</h3><p>Owner, Closed, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-school-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-school-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
