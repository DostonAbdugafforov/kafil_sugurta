<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'=>'required',
            'phone'=>'required',
            'policy_number'=>'required',
            'incident_date'=>'required|date',
            'insurance_type'=>'required',
            'description'=>'required',
            'attachments.*'=>'nullable|file|max:5000',
        ]);


        $files=[];

        if($request->hasFile('attachments')){

            foreach($request->file('attachments') as $file){

                $files[] = $file->store('claims','public');

            }
        }


        Claim::create([
            ...$data,
            'attachments'=>$files
        ]);


        return back()->with(
            'success',
            'Da\'vo arizangiz yuborildi'
        );
    }
}