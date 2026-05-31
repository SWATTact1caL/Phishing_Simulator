@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Campaign</h2>

    <form method="POST" action="{{ route('campaigns.store') }}">
        @csrf

        <div class="mb-3">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email Body</label>
            <textarea name="email_body" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Phishing Link</label>
            <input type="text" name="phishing_link" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            Create Campaign
        </button>
    </form>
</div>
@endsection