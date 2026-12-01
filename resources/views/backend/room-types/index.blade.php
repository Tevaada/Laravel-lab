@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h1>Room Type Management</h1>
        <a href="{{ route('room-types.create') }}" class="btn btn-primary mb-3">
            New Room Type
        </a>
        <ul>
            @forelse ($roomTypes as $roomType)
                <li>{{ $roomType->title }} — {{ $roomType->price }}</li>
            @empty
                <li>No room types yet.</li>
            @endforelse
        </ul>
    </div>
@endsection