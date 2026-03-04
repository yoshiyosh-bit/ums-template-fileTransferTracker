<?php

namespace App\Http\Controllers\Enrollment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\System\SrmSubject;
use App\Models\System\SysDepartment;
use App\Models\System\SrmProgram;
use App\Models\System\SysAcademicGroups;
// use App\Models\System\SysShsSubjectType;
use Illuminate\Support\Facades\Auth;

class SubjectManagerController extends Controller
{
    public function index(Request $request)
    {
        $userDept = auth()->user()->department_id;
        $userAcademicGroup = null;

        if ($userDept) {
            $userAcademicGroup = SysDepartment::where('id', $userDept)->value('academicgroup_id');
        }

        if ($userDept && $request->filled('academicgroup') && $request->academicgroup != $userAcademicGroup) {
            abort(404);
        }

        $academicgroup = SysAcademicGroups::where('is_active', 1)
            ->when($userAcademicGroup, function ($query) use ($userAcademicGroup) {
                    return $query->where('id', $userAcademicGroup);
                })
            ->orderBy('name')
            ->get();

        $selectedAcademicGroup = $request->academicgroup ?? $userAcademicGroup;

        $departments = SysDepartment::where('is_academic', 1)->where('is_active', 1)
        ->when($selectedAcademicGroup, function ($query) use ($selectedAcademicGroup) {
            return $query->where('academicgroup_id', $selectedAcademicGroup);
        })
        ->get();

        $subjects = SrmSubject::where('is_active', 1)
            ->when($selectedAcademicGroup, fn($q) => $q->where('academicgroup_id', $selectedAcademicGroup))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhereHas('ShsSubjectType', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                });
            });

        // Pagination
        $perPage = $request->per_page ?? 10;
        $subjects = $subjects->paginate($perPage)->appends($request->all());

        $subjectColumn = ($selectedAcademicGroup == 6) ? 'Subject Type' : 'Subject Code';

        foreach($subjects as $subj) {
            $subj->display_subject = ($selectedAcademicGroup == 6) 
                ? ($subj->ShsSubjectType?->name ?? '')
                : $subj->code;
        }

        return view('Enrollment.SubjectManager.index', compact('subjects', 'academicgroup', 'departments', 'subjectColumn'));
    }

    public function getPrograms($deptId)
    {
        $programs = SrmProgram::where('department_id', $deptId)->where('is_active', 1)->orderBy('name', 'asc')->get();
        return response()->json($programs);
    }

    public function store(Request $request)
    {
        $request->validate([
            'shs_subject_type_id' => 'nullable',
            'code' => 'nullable',
            'name' => 'required|string|max:255',
            'units' => 'required|numeric|min:0',
            'clock_hours' => 'required|numeric|min:0',
            'is_lab' => 'required|boolean',
            'lab_type' => 'nullable|boolean',
            'is_seminar' => 'required|boolean',
            'has_conflicts' => 'required|boolean',
            'has_energy' => 'required|boolean',
            'is_evaluated' => 'required|boolean',
            'is_graded' => 'required|boolean',
            'is_major' => 'required|boolean',
            'academicgroup_id' => 'nullable',
            'program_id' => 'nullable',
        ]);

        SrmSubject::create([
            'shs_subject_type_id' => $request->shs_subject_type_id,
            'code' => $request->code,
            'name' => $request->name,
            'units' => $request->units,
            'clock_hours' => $request->clock_hours,
            'is_lab' => $request->is_lab,
            'lab_type' => $request->lab_type,
            'is_seminar' => $request->is_seminar,
            'has_conflicts' => $request->has_conflicts,
            'has_energy' => $request->has_energy,
            'is_evaluated' => $request->is_evaluated,
            'is_graded' => $request->is_graded,
            'is_major' => $request->is_major,
            'academicgroup_id' => $request->academicgroup_id,
            'program_id' => $request->program_id,
            'is_active' => 1,
            'created_by' => Auth::user()->user_id ?? null,
        ]);

        return back()->with('message', 'Subject added successfully!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'shs_subject_type_id' => 'nullable',
            'code' => 'nullable',
            'name' => 'required',
            'units' => 'required|numeric',
            'clock_hours' => 'required|numeric',
            'is_lab' => 'required',
            'lab_type' => 'required',
            'is_seminar' => 'required',
            'has_conflicts' => 'required',
            'has_energy' => 'required',
            'is_graded' => 'required',
            'is_evaluated' => 'required',
            'is_major' => 'required',
        ]);

        $subject = SrmSubject::findOrFail($request->id);
        
        $subject->update($request->only([
            'shs_subject_type_id',
            'code',
            'name',
            'units',
            'clock_hours',
            'is_lab',
            'lab_type',
            'is_seminar',
            'has_conflicts',
            'has_energy',
            'is_graded',
            'is_evaluated',
            'is_major',
        ]) + ['updated_by' => auth()->user()->user_id,]);

        return redirect()->back()->with([
            'message' => 'Subject updated successfully!',
            'message_type' => 'success'
        ]);
    }

    public function destroy($id)
    {
        $item = SrmSubject::findOrFail($id);

        try {
            $item->is_active = 0;
            $item->updated_by = auth()->user()->user_id;
            $item->save();

            return redirect()->back()->with('message', 'Subject deactivated successfully!')
                                    ->with('message_type', 'success');
        } catch (\Exception $e) {
            return redirect()->back()->with('message', 'Failed to deactivate subject!')
                                    ->with('message_type', 'error');
        }
    }

}