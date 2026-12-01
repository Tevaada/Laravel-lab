<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;

class RoomTypeController extends Controller
{
    public function index(){
        $roomTypes = RoomType::orderBy('title')->get();

        return view('backend.room-types.index', [
            'roomTypes' => $roomTypes,
        ]);
    }

    public function create(){
        return view('backend.room-types.create');
    }

    public function store(Request $request){
        
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'thumbnail' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'star' => ['required', 'integer', 'between:1,5'],
            'accessories' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['accessories'] = preg_split(
            '/\s*,\s*/',
            trim($validated['accessories'] ?? ''),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        RoomType::create($validated);

        return redirect()->route('room-types.index');
    }
}
