<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $ratee_date
 * @property string|null $period
 * @property string $faculty_name
 * @property string $faculty_email
 * @property string|null $faculty_position
 * @property string|null $faculty_department
 * @property string|null $objective_summary
 * @property string|null $faculty_comments
 * @property string|null $discussed_with
 * @property string|null $discussed_date
 * @property string|null $assessed_by
 * @property string|null $assessed_date
 * @property string|null $final_rating_date
 * @property int|null $core_1_q
 * @property int|null $core_1_e
 * @property int|null $core_1_t
 * @property float|null $core_1_avg
 * @property string|null $core_1_actual
 * @property string|null $core_1_remark
 * @property int|null $core_2_q
 * @property int|null $core_2_e
 * @property int|null $core_2_t
 * @property float|null $core_2_avg
 * @property string|null $core_2_actual
 * @property string|null $core_2_remark
 * @property int|null $core_3_q
 * @property int|null $core_3_e
 * @property int|null $core_3_t
 * @property float|null $core_3_avg
 * @property string|null $core_3_actual
 * @property string|null $core_3_remark
 * @property int|null $core_4_q
 * @property int|null $core_4_e
 * @property int|null $core_4_t
 * @property float|null $core_4_avg
 * @property string|null $core_4_actual
 * @property string|null $core_4_remark
 * @property int|null $core_5_q
 * @property int|null $core_5_e
 * @property int|null $core_5_t
 * @property float|null $core_5_avg
 * @property string|null $core_5_actual
 * @property string|null $core_5_remark
 * @property int|null $support_1_q
 * @property int|null $support_1_e
 * @property int|null $support_1_t
 * @property float|null $support_1_avg
 * @property string|null $support_1_actual
 * @property string|null $support_1_remark
 * @property int|null $support_2_q
 * @property int|null $support_2_e
 * @property int|null $support_2_t
 * @property float|null $support_2_avg
 * @property string|null $support_2_actual
 * @property string|null $support_2_remark
 * @property int|null $support_3_q
 * @property int|null $support_3_e
 * @property int|null $support_3_t
 * @property float|null $support_3_avg
 * @property string|null $support_3_actual
 * @property string|null $support_3_remark
 * @property int|null $support_4_q
 * @property int|null $support_4_e
 * @property int|null $support_4_t
 * @property float|null $support_4_avg
 * @property string|null $support_4_actual
 * @property string|null $support_4_remark
 * @property int|null $support_5_q
 * @property int|null $support_5_e
 * @property int|null $support_5_t
 * @property float|null $support_5_avg
 * @property string|null $support_5_actual
 * @property string|null $support_5_remark
 * @property int|null $support_6_q
 * @property int|null $support_6_e
 * @property int|null $support_6_t
 * @property float|null $support_6_avg
 * @property string|null $support_6_actual
 * @property string|null $support_6_remark
 * @property float $core_average
 * @property float $support_average
 * @property float $row_average
 * @property float $core_weighted
 * @property float $support_weighted
 * @property float $weighted_score
 * @property float $final_rating
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $submitted_at
 * @property int|null $program_head_reviewer_id
 * @property string|null $program_head_remarks
 * @property \Illuminate\Support\Carbon|null $program_head_reviewed_at
 * @property int|null $dean_reviewer_id
 * @property string|null $dean_remarks
 * @property \Illuminate\Support\Carbon|null $dean_reviewed_at
 * @property \Illuminate\Support\Collection|\App\Models\User[] $user
 * @property \App\Models\User|null $programHeadReviewer
 * @property \App\Models\User|null $deanReviewer
 */
class IpcrForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ratee_date',
        'period',
        'faculty_name',
        'faculty_email',
        'faculty_position',
        'faculty_department',
        'objective_summary',
        'faculty_comments',
        'discussed_with',
        'discussed_date',
        'assessed_by',
        'assessed_date',
        'final_rating_date',
        'core_1_actual',
        'core_1_q',
        'core_1_e',
        'core_1_t',
        'core_1_avg',
        'core_1_remark',
        'core_2_actual',
        'core_2_q',
        'core_2_e',
        'core_2_t',
        'core_2_avg',
        'core_2_remark',
        'core_3_actual',
        'core_3_q',
        'core_3_e',
        'core_3_t',
        'core_3_avg',
        'core_3_remark',
        'core_4_actual',
        'core_4_q',
        'core_4_e',
        'core_4_t',
        'core_4_avg',
        'core_4_remark',
        'core_5_actual',
        'core_5_q',
        'core_5_e',
        'core_5_t',
        'core_5_avg',
        'core_5_remark',
        'support_1_actual',
        'support_1_q',
        'support_1_e',
        'support_1_t',
        'support_1_avg',
        'support_1_remark',
        'support_2_actual',
        'support_2_q',
        'support_2_e',
        'support_2_t',
        'support_2_avg',
        'support_2_remark',
        'support_3_actual',
        'support_3_q',
        'support_3_e',
        'support_3_t',
        'support_3_avg',
        'support_3_remark',
        'support_4_actual',
        'support_4_q',
        'support_4_e',
        'support_4_t',
        'support_4_avg',
        'support_4_remark',
        'support_5_actual',
        'support_5_q',
        'support_5_e',
        'support_5_t',
        'support_5_avg',
        'support_5_remark',
        'support_6_actual',
        'support_6_q',
        'support_6_e',
        'support_6_t',
        'support_6_avg',
        'support_6_remark',
        'core_1_head_remark',
        'core_2_head_remark',
        'core_3_head_remark',
        'core_4_head_remark',
        'core_5_head_remark',
        'support_1_head_remark',
        'support_2_head_remark',
        'support_3_head_remark',
        'support_4_head_remark',
        'support_5_head_remark',
        'support_6_head_remark',
        'core_average',
        'support_average',
        'row_average',
        'core_weighted',
        'support_weighted',
        'weighted_score',
        'final_rating',
        'status',
        'submitted_at',
        'program_head_reviewer_id',
        'program_head_remarks',
        'program_head_reviewed_at',
        'dean_reviewer_id',
        'dean_remarks',
        'dean_reviewed_at',
    ];

    protected $casts = [
        'ratee_date' => 'date',
        'discussed_date' => 'date',
        'assessed_date' => 'date',
        'final_rating_date' => 'date',
        'submitted_at' => 'datetime',
        'program_head_reviewed_at' => 'datetime',
        'dean_reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function programHeadReviewer()
    {
        return $this->belongsTo(User::class, 'program_head_reviewer_id');
    }

    public function deanReviewer()
    {
        return $this->belongsTo(User::class, 'dean_reviewer_id');
    }
}
