<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // User: form kirim laporan
    public function create()
    {
        $games = Game::orderBy('title')->get();

        return view('reports.create', compact('games'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'game_id' => ['required', 'exists:games,id'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Report::create($data + ['user_id' => $request->user()->id, 'status' => 'baru']);

        return redirect()->route('home')->with('success', 'Laporan terkirim. Terima kasih!');
    }

    // Admin: daftar laporan
    public function index()
    {
        $reports = Report::with('user', 'game')->latest()->paginate(10);

        return view('admin.reports.index', compact('reports'));
    }

    public function update(Request $request, Report $report)
    {
        $data = $request->validate(['status' => ['required', 'in:baru,diproses,selesai']]);
        $report->update($data);

        return back()->with('success', 'Status laporan diperbarui.');
    }
}
