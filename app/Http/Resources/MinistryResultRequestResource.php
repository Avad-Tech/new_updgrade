<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MinistryResultRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'lga_name' => $this->lga_name,
            'class_name' => $this->class_id,
            'session' => $this->session,
            'term' => $this->term,
            'ready' => $this->ready,
            'filepath' => env('BASE_PATH_2').$this->filename,
        ];
    }
}
