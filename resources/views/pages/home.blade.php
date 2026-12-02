@extends('layouts.app')

@section('title', 'Zazentime')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Zazentime</h1>
        <p>Zazentime records one sit, the minutes, the hall, and whether you stayed until the bell without leaving the cushion.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Sits</a></div>
        <ul><li><strong>Sit</strong> — recorded on each sits row.</li><li><strong>Date</strong> — recorded on each sits row.</li><li><strong>Minutes</strong> — recorded on each sits row.</li><li><strong>Hall</strong> — recorded on each sits row.</li><li><strong>Stayed to the bell</strong> — recorded on each sits row.</li><li><strong>Posture</strong> — recorded on each sits row.</li><li><strong>Note</strong> — recorded on each sits row.</li></ul>
    </div>
</section>
@endsection
