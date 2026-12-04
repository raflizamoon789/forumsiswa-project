<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Models\Post;
use App\Models\Report;
use App\Services\KarmaPointService;
use App\Support\DbContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    // Siswa melaporkan sebuah post
    public function store(Request $request, Post $post)
    {
        Gate::authorize('report', $post);

        $validated = $request->validate([
            'reason' => 'required|in:spam,hate_speech,inappropriate,other',
            'details' => 'nullable|string|max:1000',
        ]);

        Report::create([
            'post_id' => $post->id,
            'reported_by' => $request->user()->id,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Laporan berhasil dikirim.');
    }

    // Dashboard Moderator: antrean laporan dengan eager loading & filter
    public function index(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $reports = Report::query()
            ->with([
                'post:id,user_id,community_id,content',   // FK wajib ikut di-select
                'post.user:id,name',
                'post.community:id,name',
                'reporter:id,name',
                'handler:id,name',
            ])
            ->filter($filters)
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'reviewed' THEN 2 WHEN 'resolved' THEN 3 ELSE 4 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', compact('reports'));
    }

    // Dashboard Admin: pantau semua laporan (termasuk yang sudah ditindaklanjuti)
    public function all(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $reports = Report::query()
            ->with('post.community', 'post.user:id,name', 'reporter', 'handler')
            ->filter($filters)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reports.all', compact('reports'));
    }

    // Moderator/Admin menindaklanjuti laporan
    public function resolve(Request $request, Report $report, KarmaPointService $karma)
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['dismiss', 'takedown'])],
        ]);
        $moderator = $request->user();

        try {
            DbContext::run($moderator->id, $data['action'], function () use ($report, $data, $moderator, $karma) {
                // Kunci baris: dua moderator tidak bisa memproses laporan yang sama bersamaan
                $locked = Report::whereKey($report->id)->lockForUpdate()->first();

                if (! $locked || $locked->status === 'resolved') {
                    throw new \DomainException('Laporan ini sudah diproses.');
                }

                if ($data['action'] === 'dismiss') {
                    $locked->forceFill(['status' => 'resolved', 'handled_by' => $moderator->id])->save();
                    return;
                }

                // --- takedown: reports + posts + point_logs + users (+ audit_logs via trigger) ---
                $post = Post::whereKey($locked->post_id)->lockForUpdate()->firstOrFail();

                // Semua laporan terbuka pada post yang sama ikut resolved (T1 mencatat tiap baris)
                Report::where('post_id', $post->id)
                    ->where('status', '!=', 'resolved')
                    ->update([
                        'status'     => 'resolved',
                        'handled_by' => $moderator->id,
                        'updated_at' => now(),
                    ]);

                $karma->penalizePostTakedown($post);

                $post->delete();
            });
        } catch (\DomainException $e) {
            return back()->withErrors(['report' => $e->getMessage()]);
        }

        $message = $data['action'] === 'takedown'
            ? 'Post diturunkan dan laporan diselesaikan.'
            : 'Laporan ditolak (dismiss) dan diselesaikan.';

        return redirect()->route('reports.index')
            ->with('status', $message)
            ->with('success', $message);
    }
}
