<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

use App\Models\Student\Student;
use App\Models\Classes;
use App\Models\StudentResult;
use App\Models\Subject;

class ResultsRequestExportPerSheet implements FromArray, WithTitle, WithHeadings
{
    protected $school_id;
    protected $school_name;
    protected $class;
    protected $session;
    protected $term;

    public function __construct($school_id, $school_name, $class, $session, $term)
    {
        $this->school_id       = $school_id;
        $this->school_name       = $school_name;
        $this->class       = $class;
        $this->session       = $session;
        $this->term       = $term;
    }


    public function headings():array
    {
        return [
                'Student ID',
                'Student Name',
                'Subject',
                'CA Score',
                'CA Score',
                'Exam Score'
        ];
    }

    public function array(): array
    {
        $class_array = array();

        if($this->class == 'JSS1'){
            $class_array = ['JSS 1', 'JSS1', 'JS 1', 'JS1'];
        }
        elseif($this->class == 'JSS2'){
            $class_array = ['JSS 2', 'JSS2', 'JS 2', 'JS2'];
        }
        elseif($this->class == 'JSS3'){
            $class_array = ['JSS 3', 'JSS3', 'JS 3', 'JS3'];
        }
        elseif($this->class == 'SS1'){
            $class_array = ['SS 1', 'SS1'];
        }
        elseif($this->class == 'SS2'){
            $class_array = ['SS 2', 'SS2'];
        }
        elseif($this->class == 'SS3'){
            $class_array = ['SS 3', 'SS3'];
        }

        $class = Classes::where('school_id', $this->school_id)
                        ->whereBetween('class_name', $class_array)
                        ->first();

        $getResultsCollection =  array();

        if(!empty($class)){
            $student_results = StudentResult::select('student_id', 'subject_id', 'ca_score', 'ca2_score', 'exam_score', 'weighted_average')
                                            ->where('school_id', $this->school_id)
                                            ->where('class_id', $class->id)
                                            ->where('session', $this->session)
                                            ->where('term', $this->term)
                                            ->offset(0)
                                            ->limit(200)
                                            ->orderBy('student_id')
                                            ->groupBy('student_id', 'id')->get();


            if(count($student_results) > 0){
                foreach ($student_results as $result_value) {
                    $student_data = Student::where('id', $result_value->student_id)
                                                ->first();
                    $student_name = '';
                    if(!empty($student_data)){
                        $student_name = $student_data->surname.' '.$student_data->firstname;
                    }

                    $subject_data = Subject::where('id', $result_value->subject_id)
                                            ->first();
                    $subject_name = (!empty($subject_data)) ? $subject_data->subject_name: '';

                    $getResultsCollection[] = array('student_id' => $result_value->student_id, 'student_name' => $student_name, 'subject_name' => $subject_name, 'ca_score' => $result_value->ca_score, 'ca2_score' => $result_value->ca2_score, 'exam_score' => $result_value->exam_score);
                }
            }
        }

        return $getResultsCollection;
    }

    public function title(): string
    {
        return $this->school_name;
    }
}
