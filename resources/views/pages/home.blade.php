@extends('layouts.app')

@section('title', 'Findnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Findnote</h1>
        <p>Findnote stores a note with the exact words you expect to search for later.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Search</a>
        </div>
        <ul><li><strong>Title</strong> — stored on each Searchable Notes record.</li><li><strong>Search words</strong> — stored on each Searchable Notes record.</li><li><strong>Body</strong> — stored on each Searchable Notes record.</li><li><strong>Easy to find</strong> — stored on each Searchable Notes record.</li></ul>
    </div>
</section>
@endsection
