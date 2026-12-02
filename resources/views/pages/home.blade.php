@extends('layouts.app')

@section('title', 'Reconcile')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Reconcile</h1>
        <p>Reconcile matches a bank line to a book line and marks it cleared.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Reconcile</a>
        </div>
        <ul><li><strong>Bank line</strong> — stored on each Bank Reconciliation record.</li><li><strong>Book line</strong> — stored on each Bank Reconciliation record.</li><li><strong>Amount</strong> — stored on each Bank Reconciliation record.</li><li><strong>Cleared</strong> — stored on each Bank Reconciliation record.</li></ul>
    </div>
</section>
@endsection
