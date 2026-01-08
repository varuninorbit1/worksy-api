<?php

/**
 * Created by PhpStorm.
 * User: Varun
 * Date: 5/30/2020
 * Time: 7:28 PM
 */

namespace App\Http\Controllers\ActionControllers;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobActionControllerAuthi extends Controller
{
    // ~/api/conact/SomeAction/first
    /**
     * SomeActionController constructor.
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }


    /*
    states of job
1 created
2 accepted
3 ready
4 started
5 ended
6 archived

in need to create a controller with these functions
the functions would be*/

    public function createJob()
    {
        //here the request will get the job details which will be having json data as
        /*
    {
    "category": "Cleaning Services",
    "subcategory": "Outdoor Cleaning",
    "task": "Water Tank Cleaning",
    "id": "1",  //this is the task id
    "customer_id": \Auth::user()->id, //this is the customer id who is creating the job
    "state": "created",
    "slugs": {
        "category": "cleaning-services",
        "subcategory": "outdoor-cleaning",
        "task": "water-tank-cleaning"
 }

    this all will be in the $this->request.
    After getting this request it shoule be stored in the jobs table with state as created.

    the job table structure is as below
job_id	bigint(20) unsigned Auto Increment
customer_id	bigint(20) unsigned
worker_id	bigint(20) unsigned NULL
category	longtext utf8mb4_bin
status	varchar(255)
created_at	timestamp NULL
updated_at	timestamp NULL

Indexes
PRIMARY	job_id
INDEX	customer_id
INDEX	worker_id
INDEX	status
 */


        // Validate incoming request
        /*
        $validated = $this->request->validate([
            'category'    => 'required|string',
            'subcategory' => 'required|string',
            'task'        => 'required|string',
            'id'          => 'required|integer', // task id
            'state'       => 'nullable|string',
            'slugs'       => 'nullable|array',
        ]);*/

        // Create job
        $request = $this->request;

        $job = Job::create([
            'customer_id' => Auth::id(),
            'worker_id'   => null,
            'category'    => json_encode($request->input('slugs')),
            'status'      => 'created', // force status
        ]);

        return response()->json([
            'message' => 'Job created successfully',
            'job'     => $job,
        ], 201);

        return response()->json(['message' => 'Job created successfully','data'=>$job], 201);
    }

    public function acceptJob()
    {
        //code to accept job
    }

    public function readyJob()
    {
        //code to mark job as ready
    }

    public function startJob()
    {
        //code to start job
    }

    public function endJob()
    {
        //code to end job
    }

    public function archiveJob()
    {
        //code to archive job
    }
}
