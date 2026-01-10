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

        return response()->json(['message' => 'Job created successfully', 'data' => $job], 201);
    }

    public function jobDetails()
    {
        $request = $this->request;
        $jobId = $request->input('jobId');
        $job = Job::find($jobId);
        if (!$job) {
            return response()->json(['message' => 'Job not found'], 404);
        } else {
            return response()->json(['message' => 'Job details fetched successfully', 'data' => json_decode($job->category)], 200);
        }
    }

    public function jobsList()
    {
        $jobs = Job::all();
        return response()->json(['message' => 'Jobs fetched successfully', 'data' => $jobs], 200);
    }

    public function workerJobs(): \Illuminate\Http\JsonResponse
    {
        $jobs = Job::all();

        $formattedJobs = $jobs->map(function ($job) {

            // Handle null or invalid JSON safely
            $meta = null;
            if (!empty($job->category) && $job->category !== 'null') {
                $meta = json_decode($job->category, true);
            }

            return [
                'id' => (int) $job->job_id,

                // Convert slug to human-readable title
                'title' => isset($meta['task'])
                    ? ucwords(str_replace('-', ' ', $meta['task']))
                    : 'Untitled Job',

                // Convert slug to readable category
                'category' => isset($meta['category'])
                    ? ucwords(str_replace('-', ' ', $meta['category']))
                    : 'Unknown',

                'subcategory' => isset($meta['subcategory'])
                    ? ucwords(str_replace('-', ' ', $meta['subcategory']))
                    : 'Unknown',

                // Normalize status for frontend
                'status' => match ($job->status) {
                    'created'  => 'pending',
                    'accepted' => 'accepted',
                    'completed' => 'completed',
                    default    => 'pending'
                },

                // Build frontend-friendly slugs
                'slugs' => isset($meta)
                    ? implode(' / ', [
                        $meta['category'] ?? '',
                        $meta['subcategory'] ?? '',
                        $meta['task'] ?? ''
                    ])
                    : ''
            ];
        });

        return response()->json([
            'message' => 'Jobs fetched successfully',
            'data' => $formattedJobs
        ], 200);
    }


    public function acceptJob()
    {
        $jobId = $this->request->input('jobId');
        $job = Job::find($jobId);
        if (!$job) {
            //this should create an event that job is accepted and notify customer.
            //how it can be done?
            // it can be done using laravel events and listeners.
            // the event can be created using php artisan make:event JobAccepted
            // the listener can be created using php artisan make:listener NotifyCustomerOfJobAcceptance --event=JobAccepted
            // then in the event we can pass the job details and in the listener we can notify the customer using email or sms.
            return response()->json(['message' => 'Job not found'], 404);
        }
        $job->update(['status' => 'accepted','worker_id' => Auth::id()]);
        return response()->json(['message' => 'Job accepted successfully'], 200);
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
