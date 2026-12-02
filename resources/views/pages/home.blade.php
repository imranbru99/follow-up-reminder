@extends('layouts.app')

@section('title', 'Followtap')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Followtap</h1>
        <p>Followtap is a person you must contact, when, and the reason you are writing.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Follow-ups</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Follow Up Reminder record.</li><li><strong>When</strong> — stored on each Follow Up Reminder record.</li><li><strong>Reason</strong> — stored on each Follow Up Reminder record.</li><li><strong>Done</strong> — stored on each Follow Up Reminder record.</li></ul>
    </div>
</section>
@endsection
