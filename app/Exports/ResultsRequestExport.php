<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

use App\Exports\ResultsRequestExportPerSheet;

use App\Models\School;

class ResultsRequestExport implements WithMultipleSheets
{
    use Exportable;

    protected $lga_id;
    protected $class;
    protected $session;
    protected $term;

    public function __construct($lga_id, $class, $session, $term)
    {
        $this->lga_id       = $lga_id;
        $this->class       = $class;
        $this->session       = $session;
        $this->term       = $term;
    }

    public function sheets():array
    {
        $sheets = [];

        $schools = School::where('lga_id', $this->lga_id)
                            ->get();

        foreach ($schools as $school) {
            $school_id = $school->id;
            $school_name = $school->name;
            $sheets[] = new ResultsRequestExportPerSheet($school_id, $school_name, $this->class, $this->session, $this->term);
        }

        return $sheets;
    }

}