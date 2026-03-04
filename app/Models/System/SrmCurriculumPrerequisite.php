<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SrmCurriculumPrerequisite extends Model
{
    use HasFactory;

    protected $table = 'srm_curriculum_prerequisite';

    protected $fillable = [
        'curriculum_subject_id',
        'prereq_subject_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public function curriculumSubject()
    {
        return $this->belongsTo(SrmCurriculumSubject::class, 'curriculum_subject_id');
    }

    public function prereqSubject()
    {
        return $this->belongsTo(SrmSubject::class, 'prereq_subject_id');
    }
    public function createdByUser()
    {
        return $this->belongsTo(SrmUsers::class, 'created_by', 'user_id');
    }

    public function updatedByUser()
    {
        return $this->belongsTo(SrmUsers::class, 'updated_by', 'user_id');
    }
}
