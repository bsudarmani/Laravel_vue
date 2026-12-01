<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'name'=>$this->user?->name,
            'email'=>$this->user?->email,
            'department'=>$this->department,
            'designation'=>$this->designation,
            'salary'=>$this->salary,
            'status'=>$this->status,
        ];
    }
}
