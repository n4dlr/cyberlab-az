<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Report;
use App\Services\AuditService;
use App\Services\MarkdownService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        private AuditService $audit,
        private MarkdownService $markdown,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $reports = Report::with(['challenge.lesson', 'reviewer'])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(function (Report $r) {
                $r->rendered_html = $this->markdown->toSafeHtml($r->body_md);

                return $r;
            });

        $challenges = Challenge::with('lesson')->orderBy('id')->get();

        if ($request->expectsJson()) {
            return response()->json(['reports' => $reports]);
        }

        return view('pages.reports', compact('reports', 'challenges'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'challenge_id' => ['required', 'integer', 'exists:challenges,id'],
            'body_md' => ['required', 'string', 'min:50', 'max:30000'],
        ]);

        $report = Report::create([
            'user_id' => $user->id,
            'challenge_id' => (int) $data['challenge_id'],
            'body_md' => $data['body_md'],
            'score' => null,
            'reviewer_id' => null,
        ]);

        $this->audit->record(
            $user->id,
            'report.submitted',
            'report',
            $report->id,
            $request,
            ['challenge_id' => $report->challenge_id]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'report' => $report,
                'message' => 'Hesabat müəllim yoxlaması üçün göndərildi.',
            ], 201);
        }

        return back()->with('status', 'Hesabat uğurla göndərildi və yoxlama növbəsinə əlavə edildi.');
    }

    public function grade(Request $request, int $id)
    {
        $report = Report::findOrFail($id);
        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $report->update([
            'score' => (int) $data['score'],
            'reviewer_id' => $request->user()->id,
        ]);

        $this->audit->record(
            $request->user()->id,
            'report.graded',
            'report',
            $report->id,
            $request,
            ['score' => $report->score]
        );

        if ($request->expectsJson()) {
            return response()->json(['report' => $report]);
        }

        return back()->with('status', "Hesabat qiymətləndirildi: {$report->score}/100.");
    }
}
