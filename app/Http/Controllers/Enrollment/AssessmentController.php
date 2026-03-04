<?php

namespace App\Http\Controllers\Enrollment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\System\SysTerms;
use App\Models\System\SrmStudents;
use App\Models\System\SrmPayment;
use App\Models\System\SrmInstallmentScheme;
use App\Models\System\SrmDiscountManager;
use App\Models\System\SrmEnrolledSubjects;
use App\Models\System\SrmAssessment;
use App\Models\System\SrmFeesPost;
use App\Models\System\SrmFeesTuition;
use App\Models\System\SysFeesType;
use App\Models\System\SrmFeesManagement;
use App\Models\System\SrmInstallmentPaymentSchedule;
use App\Models\System\SrmInstallmentFeesBreakdown;
use App\Models\System\SrmAssessmentPaymentDue;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $terms = SysTerms::where('is_active', 1)->get();
        $selectedYear = $request->get('year') ?? date('Y'); 
        $year = $selectedYear;
        $term_id = $request->term_id;
        $search = $request->search;
        $selected_student = $request->student;

        // STUDENT LIST
        $students = SrmStudents::query();
        if ($search) {
            $students->where(function ($q) use ($search) {
                $q->where('application_number', 'LIKE', "%{$search}%")
                ->orWhere('student_number', 'LIKE', "%{$search}%")
                ->orWhere('lastname', 'LIKE', "%{$search}%")
                ->orWhereRaw("CONCAT(firstname,' ',lastname) LIKE ?", ["%{$search}%"])
                ->orWhereRaw("CONCAT(lastname,' ',firstname) LIKE ?", ["%{$search}%"]);
            });
        }
        $students = $students->orderBy('lastname')->paginate(99);

        // DEFAULT VALUES
        $studentInfo = null;
        $backacc = 0;
        $prereg = 0;
        $enrolled = collect();
        $tuitionDisplay = [
            'units_minor' => 0,
            'units_major' => 0,
            'rate_regular' => 0,
            'rate_major' => 0,
            'tuition_fee' => 0,
        ];
        $miscFeeDetails = collect();
        $labFeeBreakdown = collect();
        $totalLabRate = 0;
        $totalLabDeposit = 0;
        $unitSummary = [
            'units' => 0,
            'units_minor' => 0,
            'units_major' => 0,
            'clock_total' => 0,
            'clock_minor' => 0,
            'clock_major' => 0,
        ];
        $installmentFee = 0;
        $payments = collect();
        $discounts = collect();
        $installmentBasis = collect();
        $selectedInstallmentScheme = null;

        if ($selected_student && $year && $term_id) {

            // STUDENT INFO
            $studentInfo = SrmStudents::where('application_number', $selected_student)->orWhere('student_number', $selected_student)->first();

            // PRE-REG PAYMENT
            $preregQuery = SrmPayment::where('payment_code_type_id', 1)->where('payment_for_id', 1)->where('year', $year)->where('term_id', $term_id)->where('is_active', 1);

            if ($studentInfo->student_id) {
                $preregQuery->where('student_id', $studentInfo->student_id);
            } else {
                $preregQuery->where('application_number', $studentInfo->application_number);
            }

            $prereg = $preregQuery->sum('amount_to_pay');

            if ($studentInfo) {
                $studentInfo->assessment = SrmAssessment::where('application_number', $studentInfo->application_number)
                            ->where('year', $year)
                            ->where('term_id', $term_id)
                            ->where('is_active', 1)
                            ->first();

                $academicGroupId = $studentInfo->program?->department?->academicgroup_id;
                $studentProgramId = $studentInfo->program_id;
                $studentStatusId  = $studentInfo->studentstatus_id;

                // Load payments & discounts
                $payments = SrmInstallmentScheme::where('academicgroup_id', $academicGroupId)
                            ->where('year', $year)
                            ->where('term_id', $term_id)
                            ->where('is_active', 1)
                            ->get();
                $discounts = SrmDiscountManager::where('academicgroup_id', $academicGroupId)
                            ->where('year', $year)
                            ->where('term_id', $term_id)
                            ->where('is_active', 1)
                            ->get();

                // Compute installment fee based on assessment
                if ($studentInfo->assessment && $studentInfo->assessment->paymentscheme_id) {
                    $selectedScheme = $payments->firstWhere('id', $studentInfo->assessment->paymentscheme_id);
                    $installmentFee = $selectedScheme->amount ?? 0;
                }

                // Enrolled Subjects
                $enrolled = SrmEnrolledSubjects::with('subject', 'classSchedule.subject')
                            ->where('application_number', $studentInfo->application_number)
                            ->where('year', $year)
                            ->where('term_id', $term_id)
                            ->where('is_active', 1)
                            ->get();

                // Compute Units & Clock Hours
                $units_minor = $units_major = $clock_minor = $clock_major = 0;
                foreach ($enrolled as $e) {
                    $subj = $e->subject;
                    if (!$subj) continue;
                    if (($subj->valid_units ?? 1) != 1) continue;

                    if ($subj->is_major) {
                        $units_major += $subj->units ?? 0;
                        $clock_major += $subj->clock_hours ?? 0;
                    } else {
                        $units_minor += $subj->units ?? 0;
                        $clock_minor += $subj->clock_hours ?? 0;
                    }
                }

                $unitSummary = [
                    'units' => $units_minor + $units_major,
                    'units_minor' => $units_minor,
                    'units_major' => $units_major,
                    'clock_total' => $clock_minor + $clock_major,
                    'clock_minor' => $clock_minor,
                    'clock_major' => $clock_major,
                ];

                // Tuition
                $tuition = SrmFeesTuition::where('year', $year)->where('program_id', $studentProgramId)->where('is_active', 1)->first();
                $rateRegular = $tuition->rate_regular ?? 0;
                $rateMajor   = $tuition->rate_major ?? 0;
                $tuitionFee = ($clock_major * $rateMajor) + ($clock_minor * $rateRegular);

                $tuitionDisplay = [
                    'units_minor' => $units_minor,
                    'units_major' => $units_major,
                    'rate_regular' => number_format($rateRegular, 2),
                    'rate_major' => number_format($rateMajor, 2),
                    'tuition_fee' => $tuitionFee,
                ];

                // Misc Fees
                $miscFeeDetails = [];
                $feeTypes = SysFeesType::all();
                foreach ($feeTypes as $feeType) {
                    $miscFees = SrmFeesPost::where('srm_fees_post.is_active', 1)
                        ->where('srm_fees_post.year', $year)
                        ->where('srm_fees_post.term', $term_id)
                        ->where('srm_fees_post.academicgroup_id', $academicGroupId)
                        ->where('srm_fees_post.fee_types_id', $feeType->id)
                        ->where(function ($q) use ($studentProgramId, $feeType) {
                            if ($feeType->id != 9) {
                                $q->where('srm_fees_post.program_id', $studentProgramId)
                                ->orWhereNull('srm_fees_post.program_id');
                            } else {
                                $q->where('srm_fees_post.program_id', $studentProgramId);
                            }
                        })
                        ->where(function ($q) use ($studentStatusId) {
                            $q->where('srm_fees_post.studentstatus_id', $studentStatusId)
                            ->orWhereNull('srm_fees_post.studentstatus_id');
                        })
                        ->join('sys_fees_types', 'srm_fees_post.fee_types_id', '=', 'sys_fees_types.id')
                        ->join('srm_fees_management', 'sys_fees_types.fee_management_id', '=', 'srm_fees_management.id')
                        ->distinct()
                        ->select(
                            'srm_fees_post.id',
                            'srm_fees_post.fee_name',
                            'srm_fees_post.rate',
                            'sys_fees_types.name as sys_type_name',
                            'srm_fees_management.name as mgmt_type_name',
                            'sys_fees_types.fee_management_id'
                        )
                        ->get();

                    foreach ($miscFees as $misc) {
                        $typeName = $misc->fee_management_id == 2 ? $misc->sys_type_name : $misc->mgmt_type_name . ' Breakdown';
                        $miscFeeDetails[$feeType->id][] = [
                            'id' => $misc->id,
                            'name' => $misc->fee_name,
                            'rate' => $misc->rate,
                            'type' => $typeName,
                        ];
                    }
                }

                // Lab Fees
                $labFeeBreakdown = collect();
                $totalLabRate = $totalLabDeposit = 0;

                if ($enrolled->isNotEmpty()) {
                    $subjectIds = $enrolled->pluck('subject_id')->filter()->unique()->values();

                    if ($subjectIds->isNotEmpty()) {
                        $labFees = SrmFeesPost::with('classSchedule.subject')
                            ->where('year', $year)
                            ->where('term', $term_id)
                            ->where('academicgroup_id', $academicGroupId)
                            ->whereNull('fee_types_id')
                            ->where('is_active', 1)
                            ->whereHas('classSchedule.subject', function ($q) use ($subjectIds) {
                                $q->whereIn('id', $subjectIds);
                            })
                            ->get();

                        $labFeeBreakdown = $labFees
                            ->groupBy(fn ($item) => $item->rate . '|' . $item->deposit)
                            ->map(function ($group) use (&$totalLabRate, &$totalLabDeposit) {
                                $first = $group->first();
                                $totalLabRate += $first->rate ?? 0;
                                $totalLabDeposit += $first->deposit ?? 0;

                                $subjects = $group->map(function ($item) {
                                    if ($item->classSchedule && $item->classSchedule->subject) {
                                        return $item->classSchedule->subject->code . ' : ' . $item->classSchedule->section;
                                    }
                                    return null;
                                })->filter()->unique()->values();

                                return [
                                    'rate' => $first->rate ?? 0,
                                    'deposit' => $first->deposit ?? 0,
                                    'subjects' => $subjects,
                                ];
                            })->values();
                    }
                }

            // Load all installment schemes for this academic group, year & term
            $allInstallmentSchedules = SrmInstallmentScheme::where('academicgroup_id', $academicGroupId)
                ->where('year', $year)
                ->where('term_id', $term_id)
                ->get()
                ->mapWithKeys(function ($scheme) use ($unitSummary, $enrolled, $backacc, $prereg) {

                    // FeesBreakdown
                    $fees = SrmInstallmentFeesBreakdown::where('installment_scheme_id', $scheme->id)->where('is_active', 1)->get();

                    // OtherFees
                    $otherFees = SysFeesType::where('fee_management_id', 3)
                        ->whereHas('feesPosts', function ($q) use ($scheme) {
                            $q->where('is_active', 1)
                            ->where('year', $scheme->year)
                            ->where('term', $scheme->term_id)
                            ->where('academicgroup_id', $scheme->academicgroup_id)
                            ->where('program_id', $scheme->program_id);
                        })
                        ->get();

                    // Group breakdowns by payment_count
                    $schedules = $fees->groupBy('payment_count')->map(function ($paymentGroup, $paymentNumber)  use ($scheme, $otherFees, $unitSummary, $enrolled, $backacc, $prereg) {

                        $scheduleRecord = SrmInstallmentPaymentSchedule::where('installment_scheme_id', $scheme->id)
                            ->where('order', $paymentNumber)
                            ->where('is_active', 1)
                            ->first();

                        $totalAmount = 0;

                        // TuitionFees
                        $tuitionRate = SrmInstallmentFeesBreakdown::where('installment_scheme_id', $scheme->id)
                            ->where('payment_count', $paymentNumber)
                            ->where('fee_management_id', 1)
                            ->where('is_active', 1)
                            ->value('rate') ?? 0;

                        $tuitionRecord = SrmFeesTuition::where('year', $scheme->year)->where('is_active', 1)->first();

                        $clockMajor = $enrolled->sum(fn($e) => $e->subject?->is_major ? $e->subject->clock_hours : 0);
                        $clockMinor = $enrolled->sum(fn($e) => !$e->subject?->is_major ? $e->subject->clock_hours : 0);

                        $tuitionBase = ($clockMajor * ($tuitionRecord->rate_major ?? 0)) + ($clockMinor * ($tuitionRecord->rate_regular ?? 0));

                        $tuitionAmount = ($tuitionBase * $tuitionRate) / 100;
                        $totalAmount += $tuitionAmount;

                        // InstallmentFees
                        $installmentFee = SrmInstallmentFeesBreakdown::where('installment_scheme_id', $scheme->id)
                            ->where('payment_count', $paymentNumber)
                            ->where('discount_management_id', 3)
                            ->where('is_active', 1)
                            ->value('rate') ?? 0;

                        $installmentAmount = (($scheme->installment_fee ?? 0) * $installmentFee) / 100;
                        $totalAmount += $installmentAmount;

                        // RegularFees
                        foreach ($paymentGroup as $row) {
                            $fee_amount = 0;
                            
                            if ($row->fee_post_id && $row->feePost) {
                                $baseRate = $row->feePost->rate ?? 0;

                                $breakdownRate = optional($row->feePost->breakdowns)->sum(fn($b) => $b->rate ?? 0);
                                $fee_amount = (($baseRate + $breakdownRate) * ($row->rate ?? 0)) / 100;

                            } elseif ($row->fee_types_id) {
                                $baseRate = SrmFeesPost::where('fee_types_id', $row->fee_types_id)
                                            ->where('is_active', 1)
                                            ->value('rate') ?? 0;

                                $fee_amount = ($baseRate * ($row->rate ?? 0)) / 100;

                                if ($row->feeType && $row->feeType->breakdowns) {
                                    foreach ($row->feeType->breakdowns as $bd) {
                                        $bdBaseRate = SrmFeesPost::where('fee_types_id', $bd->fee_types_id)
                                                    ->where('is_active', 1)
                                                    ->value('rate') ?? 0;

                                        $fee_amount += ($bdBaseRate * ($bd->rate ?? 0)) / 100;
                                    }
                                }
                            }

                            $totalAmount += $fee_amount;
                        }

                        // Less in due upon enrollment
                        if ((int)$paymentNumber === 1) {
                            $totalDeductions = ($backacc ?? 0) + ($prereg ?? 0);

                            if ($totalDeductions > 0) {
                                $totalAmount = max(0, $totalAmount - $totalDeductions);
                            }
                        }

                        return [
                            'installment_scheme_id' => $scheme->id,
                            'payment_sched_id' => $scheduleRecord->id ?? null,
                            'scheme_name' => $scheme->scheme_name,
                            'description' => SrmInstallmentPaymentSchedule::where('installment_scheme_id', $scheme->id)->where('order', $paymentNumber)->where('is_active', 1)->value('description'),
                            'amount' => $totalAmount,
                        ];
                    })

                ->values()
                ->toArray();

                // Total Row
                $schedules[] = [
                    'installment_scheme_id' => $scheme->id,
                    'scheme_name' => $scheme->scheme_name,
                    'description' => 'Total',
                    'amount' => collect($schedules)->sum('amount'),
                ];

                return [$scheme->id => $schedules];
            });

            // Flatten for Blade
            $installmentBasis = collect($allInstallmentSchedules)->flatten(1)->values();

            }
        }

        $tuitionFee = $tuitionDisplay['tuition_fee'] ?? 0;

        // Compute Total Fees Due (tuition + misc + lab + installment)
        $totalMiscFees = collect($miscFeeDetails)->flatten(1)->sum('rate');
        $totalFeesDue = $tuitionFee + $totalMiscFees + $installmentFee + $totalLabRate + $totalLabDeposit;
        $overallTotalFeesDue = $totalFeesDue - $backacc;
        $netAmount = $totalFeesDue - $prereg;



        return view('Enrollment.Assessment.index', compact(
            'terms', 'year', 'selectedYear', 'term_id', 'search', 'students', 'studentInfo', 'unitSummary','payments','discounts','backacc','prereg','enrolled',
            'tuitionDisplay', 'miscFeeDetails', 'labFeeBreakdown', 'totalLabRate', 'totalLabDeposit', 'installmentFee', 'installmentBasis', 'selectedInstallmentScheme',
            'totalFeesDue', 'overallTotalFeesDue', 'netAmount'
        ));
    }

    public function store(Request $request)
    {
        $year = $request->year;
        $term_id = $request->term_id;
        $application_number = $request->application_number; 
        $student_number = $request->student_number; 
        $academicgroup_id = $request->academicgroup_id; 
        $department_id = $request->department_id; 
        $program_id = $request->program_id; 
        $studentstatus_id = $request->studentstatus_id; 
        $year_level_id = $request->year_level_id;
        
        $paymentscheme_id = $request->paymentscheme_id ?? null;
        $discount_id = $request->discount_id ?? null;

        $bankacc = $request->bankacc ?? 0;

        $existing = SrmAssessment::where('application_number', $application_number)->where('year', $year)->where('term_id', $term_id)->where('is_active', 1)->first();

        if ($existing) {
            // Assign $assessment for later reference
            $assessment = $existing;
            
            // Deactivate the existing assessment
            $existing->update([
                'is_active'  => 0,
                'updated_by' => auth()->user()->user_id,
            ]);

            // Deactivate old dues
            SrmAssessmentPaymentDue::where('assessment_id', $existing->id)->update([
                'is_active'  => 0,
                'updated_by' => auth()->user()->user_id,
            ]);

        } else {
            // Create new assessment
            $assessment = SrmAssessment::create([
                'year'               => $year,
                'term_id'            => $term_id,
                'application_number' => $application_number,
                'student_number'     => $student_number,
                // 'academicgroup_id'   => $academicgroup_id,
                'department_id'      => $department_id,
                'program_id'         => $program_id,
                'studentstatus_id'   => $studentstatus_id,
                'year_level_id'      => $year_level_id,
                'paymentscheme_id'   => $paymentscheme_id,
                'discount_id'        => $discount_id,
                'bank_account'       => $bankacc,
                'created_by'         => auth()->user()->user_id,
            ]);

            // Save Installment Basis ONLY for new assessment
            $installments = $request->installments ?? [];

            foreach ($installments as $row) {
                if (!empty($row['payment_sched_id'])) {
                    SrmAssessmentPaymentDue::create([
                        'year'             => $year,
                        'term_id'          => $term_id,
                        'assessment_id'    => $assessment->id,
                        'payment_sched_id' => $row['payment_sched_id'], 
                        'amount'           => $row['amount'] ?? 0,
                        'created_by'       => auth()->user()->user_id,
                    ]);
                }
            }
        }

        return redirect()->route('enrollment.assessment.index', [
            'year' => $year,
            'term_id' => $term_id,
            'student' => $application_number,
        ])->with('message', 'Assessment and installment dues successfully saved!')->with('message_type', 'success');
    }

}
