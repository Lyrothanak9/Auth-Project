@extends('layouts.app')
@section('content')

<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width:700px;">
        <div class="card-body">

            <h4 class="mb-4">Send an Email</h4>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('email.store') }}" method="POST">
                @csrf

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Title">
                </div>

                <!-- Body -->
                <div class="mb-3">
                    <label class="form-label">Body</label>
                    <textarea name="body" rows="5" class="form-control"
                        placeholder="Type your email body."></textarea>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="/" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Send</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection  