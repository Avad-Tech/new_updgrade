<?php

namespace App\Models\Ministry;

use Illuminate\Database\Eloquent\Model;

class ResultRequest extends Model
{	
    protected $table = 'result_requests';

    protected $fillable = ['lga_id', 'class_id', 'session', 'term', 'ready', 'filename'];

    public $timestamps = true;

    public static $rules = [
        'lga_id' => 'required|integer',
        'class_id' => ["required", "in:JSS1,JSS2,JSS3,SS1,SS2,SS3"],
        'session' => 'required|digits:4',
        'term' => ['required','in:First,Second,Third']
    ];
}
