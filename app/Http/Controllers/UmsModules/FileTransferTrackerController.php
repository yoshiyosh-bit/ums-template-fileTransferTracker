<?php

namespace App\Http\Controllers\UmsModules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\System\srm_requests_list;

class FileTransferTrackerController extends Controller
{
    public function create()
    {
        return view('umsModules.fileTransferTracker.index');
    }
    public function viewRequest()
    {
        $requests = srm_requests_list::all();
        return view('umsModules.fileTransferTracker.viewRequest',compact('requests'));
    }
    public function depheadview()
    { 
        $requests = srm_requests_list::all();
        return view('umsModules.fileTransferTracker.depheadview',compact('requests'));
    }
}
