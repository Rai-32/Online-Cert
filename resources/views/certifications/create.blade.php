@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">Add Certification</div>
    <div class="card-body">
        <form action="/certifications" method="POST">
            @csrf
            @include('certifications._form')
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="/certifications" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection