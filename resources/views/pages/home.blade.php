@extends('layouts.app')

@section('title', 'Weekcal')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Weekcal</h1>
        <p>Weekcal places an event on a weekday with a time word and a home-or-out flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Week</a>
        </div>
        <ul><li><strong>Day</strong> — stored on each Weekly Calendar record.</li><li><strong>Title</strong> — stored on each Weekly Calendar record.</li><li><strong>Time</strong> — stored on each Weekly Calendar record.</li><li><strong>Out of home</strong> — stored on each Weekly Calendar record.</li></ul>
    </div>
</section>
@endsection
