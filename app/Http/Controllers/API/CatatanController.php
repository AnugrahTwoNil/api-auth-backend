<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->catatan()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'isi' => 'required|string',
        ]);

        // The owner comes from the token, never from a user_id sent by the client
        $catatan = $request->user()->catatan()->create($data);

        return response()->json([
            'success' => true,
            'message' => 'Catatan tersimpan.',
            'data' => $catatan,
        ], 201);
    }
}