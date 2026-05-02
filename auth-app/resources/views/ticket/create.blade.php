@extends('layouts.app')
@section('content')
    

<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width:700px;">
        <div class="card-body">

            <h4 class="mb-4">Submit a new ticket</h4>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('ticket.store') }}" method="POST">
                @csrf

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Title">
                </div>

                <!-- Content -->
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" rows="5" class="form-control"
                        placeholder="Feel free to ask us any question."></textarea>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="/" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection