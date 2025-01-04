<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Exports\ResultsRequestExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\DB;
use App\Models\Ministry\ResultRequest;

class ResultRequestExportCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ministry:result-request-export';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'For exporting CA results for all schools in LGA from ministry account';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $requests = ResultRequest::where('ready', '=', 0)->get();

        if(count($requests) > 0){
            foreach ($requests as $req) {
                $lga_id = $req->lga_id;
                $class_id = $req->class_id;
                $session = $req->session;
                $term = $req->term;       
                $filename = $req->filename;               

                Excel::store(new ResultsRequestExport($lga_id, $class_id, $session, $term), $filename);
            }
        }
    }
}
