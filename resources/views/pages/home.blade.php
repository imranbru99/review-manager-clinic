@extends('layouts.app')
@section('title', 'Lanternandco')
@section('meta_description', 'In Paris, Lanternandco runs Review Manager Clinic as the daily book of the clinic, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Healthcare</p>
<h1>Review Manager Clinic</h1>
<p>In Paris, Lanternandco runs Review Manager Clinic as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lanternandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lanternandco keeps</h2>
<p class="lede">These six books are the operating record for Review Manager Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Review Manager Clinic</h3><p>Chart, Clinician, Fee, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Review Manager Clinic</h3><p>Patient, Chart, Visits, Consent</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanternandco</h3><p>Currency, Money note, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Station, Overtime ok, Badge, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Review Manager Clinic</h3><p>Supplier SKU, Supplier contact, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanternandco</h3><p>Owner, Location, Follow up, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lanternandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@review-manager-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@review-manager-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
