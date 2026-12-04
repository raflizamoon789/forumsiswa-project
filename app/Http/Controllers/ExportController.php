<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
    public function reportsPdf(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $baseQuery = Report::query()->filter($filters);
        $totalReports = (clone $baseQuery)->count();

        // Hitung penyelesaian (dismiss & takedown) dari audit_logs pada periode & alasan yang sama
        $auditQuery = DB::table('audit_logs')
            ->where('event', 'report_resolved')
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when($filters['reason'] ?? null, fn ($q, $v) => $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(payload, '$.reason')) = ?", [$v]));

        $includeResolutions = empty($filters['status']) || $filters['status'] === 'resolved';
        $resolutionCounts = $includeResolutions
            ? (clone $auditQuery)
                ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(payload, '$.action')) AS action, COUNT(*) AS total")
                ->groupBy('action')
                ->pluck('total', 'action')
            : collect();

        $dismissCount = (int) ($resolutionCounts['dismiss'] ?? 0);
        $takedownCount = (int) ($resolutionCounts['takedown'] ?? 0);

        if ($totalReports === 0 && ($dismissCount + $takedownCount) === 0) {
            return back()->with('error', 'Tidak ada data pada rentang ini.');
        }

        $reports = (clone $baseQuery)
            ->with([
                'post:id,user_id,community_id,content',
                'post.user:id,name',
                'post.community:id,name',
                'reporter:id,name',
                'handler:id,name',
            ])
            ->latest()
            ->limit(500)
            ->get();

        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $reasonCounts = (clone $baseQuery)
            ->selectRaw('reason, COUNT(*) as total')
            ->groupBy('reason')
            ->orderByDesc('total')
            ->pluck('total', 'reason');

        $reasonLabels = [
            'spam'          => 'Spam',
            'hate_speech'   => 'Ujaran Kebencian',
            'inappropriate' => 'Konten Tidak Pantas',
            'other'         => 'Lainnya',
        ];

        $topReasonKey = $reasonCounts->keys()->first();
        $topReason = $topReasonKey ? ($reasonLabels[$topReasonKey] ?? $topReasonKey) . ' (' . $reasonCounts[$topReasonKey] . ')' : '-';

        $periodLabel = match (true) {
            ! empty($filters['from']) && ! empty($filters['to']) => $filters['from'] . ' s/d ' . $filters['to'],
            ! empty($filters['from']) => 'Sejak ' . $filters['from'],
            ! empty($filters['to'])   => 'Sampai ' . $filters['to'],
            default                   => 'Semua periode',
        };

        $data = [
            'reports'       => $reports,
            'totalReports'  => $totalReports,
            'statusCounts'  => $statusCounts,
            'topReason'     => $topReason,
            'dismissCount'  => $dismissCount,
            'takedownCount' => $takedownCount,
            'periodLabel'   => $periodLabel,
            'printedAt'     => now()->format('d/m/Y H:i'),
            'printedBy'     => $request->user()->name,
            'reasonLabels'  => $reasonLabels,
        ];

        $filename = 'laporan-moderasi-' . now()->format('Ymd') . '.pdf';

        return Pdf::loadView('reports.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }

    public function reportsCsv(ReportFilterRequest $request)
    {
        $reports = Report::with(['reporter', 'post'])
            ->filter($request->validated())
            ->latest()
            ->limit(500)
            ->get();

        $filename = 'laporan-moderasi-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];
        $columns = ['No', 'Pelapor', 'Alasan', 'Detail (Lainnya)', 'Status', 'Tanggal'];

        $sanitizeCsv = static function (mixed $value): string {
            $str = (string) $value;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) {
                return "'" . $str;
            }

            return $str;
        };

        $callback = function () use ($reports, $columns, $sanitizeCsv) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($reports as $index => $report) {
                fputcsv($file, [
                    $index + 1,
                    $sanitizeCsv($report->reporter->name ?? '-'),
                    $sanitizeCsv($report->reason),
                    $sanitizeCsv($report->details ?? '-'),
                    $sanitizeCsv($report->status),
                    $report->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
