<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Assessment;
use App\Services\PredictionService as PS;
class AssessmentController extends Controller
{
    /**
     * Show the form for creating a new assessment.
     */
    public function create(): View
    {
        $ageRanges  = ['18-20','20-22','22-24','24-26','26-30'];
        $cgpaRanges = ['2.00 - 2.50','2.50 - 3.00','3.00 - 3.30','3.30 - 3.60','3.60 - 4.00'];
        $years      = ['First Year or equivalent','Second Year or equivalent','Third Year or equivalent','Fourth Year or equivalent'];

        return view('assessments.create', compact('ageRanges','cgpaRanges','years'));
    }

    /**
     * Store a newly created assessment in storage.
     */
    public function store(Request $req): RedirectResponse
    {
        $validated = $req->validate($this->rules());

        // Engineered fields
        $ageMid    = PS::midpoint($validated['age_range'] ?? null);
        $cgpaMid   = PS::midpoint($validated['cgpa_range'] ?? null);
        $genderBin = PS::genderBin($validated['gender'] ?? null);

        // Collect PHQ / GAD / PSS items from validated payload (fallback 0)
        $phqItems = [];
        foreach (range(1, 9) as $i)  { $phqItems[] = (int)($validated['phq'.$i] ?? 0); }

        $gadItems = [];
        foreach (range(1, 7) as $i)  { $gadItems[] = (int)($validated['gad'.$i] ?? 0); }

        $pssItems = [];
        foreach (range(1,10) as $i)  { $pssItems[] = (int)($validated['pss'.$i] ?? 0); }

        // Totals
        $phqTotal = PS::sum($phqItems); // 0–27
        $gadTotal = PS::sum($gadItems); // 0–21
        $pssTotal = PS::sum($pssItems); // 0–40

        // Merge all data
        $data = array_merge($validated, [
            'age_midpoint'  => $ageMid,
            'cgpa_midpoint' => $cgpaMid,
            'gender_bin'    => $genderBin,

            'phq_total'     => $phqTotal,
            'gad_total'     => $gadTotal,
            'pss_total'     => $pssTotal,

            'phq_severity'  => PS::phqSeverity($phqTotal),
            'gad_severity'  => PS::gadSeverity($gadTotal),
            'pss_severity'  => PS::pssSeverity($pssTotal),
        ]);

        $assessment = Assessment::create($data);

        return redirect()->route('assessments.show', $assessment);
    } // ✅ store() properly closed

    /**
     * Display a single assessment.
     */
    public function show(Assessment $assessment): View
    {
        return view('assessments.show', compact('assessment'));
    }

    /**
     * List paginated assessments.
     */
    public function index(): View
    {
        $assessments = Assessment::latest()->paginate(10);
        return view('assessments.index', compact('assessments'));
    }

    /**
     * Validation rules for create/store.
     */
    private function rules(): array
    {
        $q = fn ($n) => ['nullable','integer','min:0','max:3'];

        $rules = [
            'age_range'     => ['nullable','string','max:50'],
            'gender'        => ['nullable','string','max:20'],
            'academic_year' => ['nullable','string','max:60'],
            'cgpa_range'    => ['nullable','string','max:50'],
            'scholarship'   => ['required','boolean'],
        ];

        foreach (range(1,9)  as $i) { $rules['phq'.$i] = $q($i); }
        foreach (range(1,7)  as $i) { $rules['gad'.$i] = $q($i); }
        foreach (range(1,10) as $i) { $rules['pss'.$i] = $q($i); }

        return $rules;
    }
}
