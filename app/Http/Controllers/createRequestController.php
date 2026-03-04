<?php

namespace App\Http\Controllers;

use App\Models\System\srm_requests_list;
use Illuminate\Http\Request;

class createRequestController extends Controller
{
    // Store a new request
    public function store(Request $request)
    {
        srm_requests_list::create([
            'file_Origin'      => $request->input('file_Origin'),
            'file_Destination' => $request->input('file_Destination'),
            'file_Count'       => $request->input('file_Count'),
            'file_Description' => $request->input('file_Description'),
            'file_Status'      => 'Pending', // default status
        ]);

        return redirect()->back()->with('success', 'Request submitted successfully.');
    }

   public function updateStatus(Request $request, $id)
{
    $request->validate([
        'file_Status' => 'required|in:Pending,Approved,Rejected,In Transit,Completed'
    ]);

    $ticket = srm_requests_list::findOrFail($id);
    $ticket->file_Status = $request->file_Status;
    $ticket->save();

    return redirect()->back()->with('success', 'Status updated successfully.');
}
}