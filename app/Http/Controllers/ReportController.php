<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Result;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'all');
        $search = trim((string) $request->input('search', ''));
        $paymentStatus = $request->input('payment_status', 'all');

        // Academic summary & filtered rows
        $totalResults = Result::count();
        $avgScore = round((float) Result::avg('score'), 1);
        $passedCount = Result::where('score', '>=', 50)->count();
        $passRate = $totalResults > 0 ? round(($passedCount / $totalResults) * 100, 1) : 0;

        $academicRows = Result::with(['student.user', 'semester'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('course_code', 'like', "%{$search}%")
                        ->orWhere('course_title', 'like', "%{$search}%")
                        ->orWhere('grade', 'like', "%{$search}%")
                        ->orWhereHas('student', function ($s) use ($search) {
                            $s->where('student_id', 'like', "%{$search}%")
                                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                        });
                });
            })
            ->latest()
            ->take(25)
            ->get();

        // Finance summary & filtered rows
        $totalCollected = (float) Payment::where('status', 'completed')->sum('amount');
        $totalPending = (float) Payment::where('status', 'pending')->sum('amount');
        $paymentCount = Payment::count();

        $financeRows = Payment::with('user')
            ->when($paymentStatus !== 'all', fn ($q) => $q->where('status', $paymentStatus))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('reference', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
                        ->orWhere('control_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->take(25)
            ->get();

        return view('reports.index', compact(
            'tab',
            'search',
            'paymentStatus',
            'totalResults',
            'avgScore',
            'passRate',
            'academicRows',
            'totalCollected',
            'totalPending',
            'paymentCount',
            'financeRows'
        ));
    }
}