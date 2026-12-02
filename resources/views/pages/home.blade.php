@extends('layouts.app')

@section('title', 'Rollbox')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Rollbox</h1>
        <p>Rollbox groups photos by a roll name, a year, and whether they are off the camera.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Photos</a>
        </div>
        <ul><li><strong>Roll</strong> — stored on each Photo Organizer record.</li><li><strong>Year</strong> — stored on each Photo Organizer record.</li><li><strong>Count</strong> — stored on each Photo Organizer record.</li><li><strong>Off the camera</strong> — stored on each Photo Organizer record.</li></ul>
    </div>
</section>
@endsection
