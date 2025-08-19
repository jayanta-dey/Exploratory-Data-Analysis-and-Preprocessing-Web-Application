<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Assessment extends Model
{
use HasFactory;


protected $fillable = [
'age_range','age_midpoint','gender','gender_bin','academic_year',
'cgpa_range','cgpa_midpoint','scholarship',
// PHQ
'phq1','phq2','phq3','phq4','phq5','phq6','phq7','phq8','phq9',
// GAD
'gad1','gad2','gad3','gad4','gad5','gad6','gad7',
// PSS
'pss1','pss2','pss3','pss4','pss5','pss6','pss7','pss8','pss9','pss10',
'phq_total','phq_severity','gad_total','gad_severity','pss_total','pss_severity',
];
}