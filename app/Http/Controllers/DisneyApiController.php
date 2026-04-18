<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use App\Models\DisneyApi;
use Illuminate\Http\Request;

class DisneyApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         $response = Http::get('https://api.disneyapi.dev/character');

        if ($response->failed()) {
            return response()->json([
                'error' => 'Failed to fetch Disney API'
            ], 500);
        }

       return response()->json($response->json()['data']);

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(DisneyApi $disneyApi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DisneyApi $disneyApi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DisneyApi $disneyApi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DisneyApi $disneyApi)
    {
        //
    }
}
