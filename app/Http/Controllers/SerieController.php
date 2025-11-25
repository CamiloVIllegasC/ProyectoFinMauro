<?php

namespace App\Http\Controllers;

use App\Models\Serie;
use Illuminate\Http\Request;

class SerieController extends Controller
{
    public function index() {
        $series = Serie::all();
        return view('series.index', compact('series'));
    }

    public function create() {
        return view('series.create');
    }

    public function store(Request $request) {
        Serie::create($request->all());
        return redirect()->route('series.index');
    }

    public function show(Serie $series) {
        return view('series.show', ['serie' => $series]);
    }

    public function edit(Serie $series) {
        return view('series.edit', ['serie' => $series]);
    }

    public function update(Request $request, Serie $series) {
        $series->update($request->all());
        return redirect()->route('series.index');
    }

    public function destroy(Serie $series) {
        $series->delete();
        return redirect()->route('series.index');
    }
}
