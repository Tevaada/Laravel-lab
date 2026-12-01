@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h1>Create Room Type</h1>

        @if ($errors->any())
            <ul class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('room-types.store') }}">
            @csrf

            <label for="title">Title</label>
            <input id="title" name="title" class="form-control mb-3"
                   value="{{ old('title') }}" required>

            <label for="thumbnail">Thumbnail path</label>
            <input id="thumbnail" name="thumbnail" class="form-control mb-3"
                   value="{{ old('thumbnail') }}" placeholder="theme/img/room-1.jpg" required>

            <label for="price">Price</label>
            <input id="price" name="price" type="number" min="0" step="0.01"
                   class="form-control mb-3" value="{{ old('price') }}" required>

            <label for="star">Stars</label>
            <input id="star" name="star" type="number" min="1" max="5"
                   class="form-control mb-3" value="{{ old('star', 4) }}" required>

            <label for="accessories">Accessories (separate with commas)</label>
            <input id="accessories" name="accessories" class="form-control mb-3"
                   value="{{ old('accessories') }}">

            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control mb-3">{{ old('description') }}</textarea>

            <button type="submit" class="btn btn-primary">Save Room Type</button>
            <a href="{{ route('room-types.index') }}">Back to list</a>
        </form>
    </div>
@endsection