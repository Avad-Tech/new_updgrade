<?php

namespace App\Http\Controllers\Ministry\Result;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

use App\Http\Resources\MinistryResultRequestResource;
use App\Models\Ministry\ResultRequest;


class ResultRequestController extends Controller
{
    public function __construct() {
        $this->middleware('auth:ministry_api');
    }
    

    public function all(Request $request)
    {
        /*if($this->permissionDeny('view-result-requests')){
            return response()->json([
             'message' => 'Permission Denied'
            ],403);
        }*/

       $allRequests = ResultRequest::select('result_requests.id', 'lgas.name as lga_name', 'result_requests.class_id', 'result_requests.session', 'result_requests.term', 'result_requests.ready', 'result_requests.filename')->leftJoin('lgas', 'result_requests.lga_id', '=', 'lgas.id')->orderBy('id','desc')->get();

       return MinistryResultRequestResource::collection($allRequests);
    }

    public function create(Request $request)
    {
        /*if($this->permissionDeny('create-result-request')){
            return response()->json([
             'message' => 'Permission Denied'
            ],403);
        }*/

        $this->validate($request, ResultRequest::$rules);

        $filename = 'result_export_'.time().'.xlsx';

        ResultRequest::create([
            'lga_id' => $request->lga_id,
            'class_id' => $request->class_id,
            'session' => $request->session,
            'term' => $request->term,
            'ready' => 0,
            'filename' =>  $filename 
        ]);

        return response()->json([
            'data' => [
                'message' => 'Result Request Successfully Created'
            ]
        ]);

    }


    protected function permissionDeny($ability){
        Auth::shouldUse('ministry_api');
        return Gate::denies($ability);
    }

}
