<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Siswa melaporkan sebuah post
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'reason' => 'required|in:spam,hate_speech,inappropriate,other',
        ]);

        Report::create([
            'post_id' => $post->id,
            'reported_by' => $request->user()->id,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Laporan berhasil dikirim.');
    }

    // Dashboard Moderator: antrean laporan
    public function index()
    {
        $reports = Report::with('post', 'reporter')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }

    // Dashboard Admin: pantau semua laporan (termasuk yang sudah ditindaklanjuti)
    public function all()
    {
        $reports = Report::with('post.community', 'reporter', 'handler')
            ->latest()
            ->paginate(10);

        return view('reports.all', compact('reports'));
    }

    // Moderator/Admin menindaklanjuti laporan
    public function resolve(Report $report, Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:delete,ignore',
        ]);

        if ($validated['action'] === 'delete') {
            $report->post->delete();
        }

        $report->update([
            'status' => 'resolved',
            'handled_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Laporan berhasil ditindaklanjuti.');
    }
}
