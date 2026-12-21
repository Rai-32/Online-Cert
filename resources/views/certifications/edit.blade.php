@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">Edit Certification</div>
    <div class="card-body">
        <form action="/certifications/{{ $certification->id }}" method="POST">
            @csrf
            @method('PUT')
            @include('certifications._form')
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/certifications" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection