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
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

        // 2. Create notification (IDEMPOTENT)
        NotificationService::notifyOnce(
            Auth::id(),
            'job.created.' . $job->job_id,
            'Your job has been created successfully.',
            'job',
            $job->job_id
        );

        return response()->json([
            'message' => 'Job created successfully',
            'job'     => $job,
        ], 201);

        return response()->json(['message' => 'Job created successfully', 'data' => $job], 201);
    }

    public function jobDetails()
    {
        $jobId = $this->request->input('jobId');

        $job = Job::find($jobId);

        if (!$job) {
            return response()->json([
                'message' => 'Job not found'
            ], 404);
        }

        // Decode category JSON safely
        $meta = null;
        if (!empty($job->category) && $job->category !== 'null') {
            $meta = json_decode($job->category, true);
        }

        return response()->json([
            'message' => 'Job details fetched successfully',
            'data' => [
                'job_id'      => (int) $job->job_id,
                'customer_id' => (int) $job->customer_id,
                'worker_id'   => $job->worker_id ? (int) $job->worker_id : null,

                'category'    => $meta['category']    ?? null,
                'subcategory' => $meta['subcategory'] ?? null,
                'task'        => $meta['task']        ?? null,

                // ✅ CRITICAL: send REAL status
                'status'      => $job->status,

                'created_at'  => $job->created_at,
                'updated_at'  => $job->updated_at,
            ]
        ], 200);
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
            return response()->json(['message' => 'Job not found'], 404);
        }
        $job->update(['status' => 'accepted', 'worker_id' => Auth::id()]);

        // 🔔 Notify customer (idempotent)
        NotificationService::notifyOnce(
            $job->customer_id,
            'job.accepted.' . $job->job_id,
            'Your job has been accepted by a worker.',
            'job',
            $job->job_id
        );

        return response()->json(['message' => 'Job accepted successfully'], 200);
    }

    public function readyJob()
    {
        $jobId = $this->request->input('jobId');

        return DB::transaction(function () use ($jobId) {

            $job = Job::lockForUpdate()->find($jobId);

            if (!$job) {
                return response()->json(['message' => 'Job not found'], 404);
            }

            // ✅ STATE GUARD
            if ($job->status !== 'accepted') {
                return response()->json([
                    'message' => 'Job is not in accepted state',
                    'status'  => $job->status
                ], 409);
            }

            // Ensure worker is assigned
            if (!$job->worker_id) {
                return response()->json([
                    'message' => 'No worker assigned to this job'
                ], 409);
            }

            // Mark job as ready
            $job->update([
                'status' => 'ready'
            ]);

            // 🔍 Resolve WORKER USER (role_id = 3)
            $workerUserId = User::where('user_id', $job->worker_id)
                ->where('role_id', 3)
                ->value('user_id');

            if (!$workerUserId) {
                return response()->json([
                    'message' => 'Assigned worker user not found'
                ], 500);
            }

            // 🔔 Notify WORKER (idempotent)
            NotificationService::notifyOnce(
                $workerUserId,
                'job.ready.' . $job->job_id,
                'Payment has been confirmed. You may start the job.',
                'job',
                $job->job_id
            );

            return response()->json([
                'message' => 'Thanks for the payment. Job marked as ready'
            ], 200);
        });
    }

    public function startJob()
    {
        $jobId = $this->request->input('jobId');

        return DB::transaction(function () use ($jobId) {

            $job = Job::lockForUpdate()->find($jobId);

            if (!$job) {
                return response()->json(['message' => 'Job not found'], 404);
            }

            // ✅ STATE GUARD
            if ($job->status !== 'ready') {
                return response()->json([
                    'message' => 'Job is not in ready state',
                    'status'  => $job->status
                ], 409);
            }

            // Ensure worker exists
            if (!$job->worker_id) {
                return response()->json([
                    'message' => 'No worker assigned to this job'
                ], 409);
            }

            // Mark job as started
            $job->update([
                'status' => 'started'
            ]);

            // 🔍 Resolve CUSTOMER → USER
            $customerUserId = Auth::id();

            if (!$customerUserId) {
                return response()->json([
                    'message' => 'Customer user not found'
                ], 500);
            }

            // 🔔 Notify CUSTOMER (idempotent)
            NotificationService::notifyOnce(
                $customerUserId,
                'job.started.' . $job->job_id,
                'The worker has started your job.',
                'job',
                $job->job_id
            );

            return response()->json([
                'message' => 'Job started successfully'
            ], 200);
        });
    }


    public function endJob()
    {
        $jobId = $this->request->input('jobId');

        return DB::transaction(function () use ($jobId) {

            $job = Job::lockForUpdate()->find($jobId);

            if (!$job) {
                return response()->json(['message' => 'Job not found'], 404);
            }

            // ✅ STATE GUARD
            if ($job->status !== 'started') {
                return response()->json([
                    'message' => 'Job is not in started state',
                    'status'  => $job->status
                ], 409);
            }

            // Ensure worker exists
            if (!$job->worker_id) {
                return response()->json([
                    'message' => 'No worker assigned to this job'
                ], 409);
            }

            // Mark job as ended
            $job->update([
                'status' => 'ended'
            ]);

            // 🔍 Resolve CUSTOMER → USER
            $customerUserId = Auth::id();

            if (!$customerUserId) {
                return response()->json([
                    'message' => 'Customer user not found'
                ], 500);
            }

            // 🔔 Notify CUSTOMER (idempotent)
            NotificationService::notifyOnce(
                $customerUserId,
                'job.ended.' . $job->job_id,
                'Your job has been completed. Please provide feedback.',
                'feedback',
                $job->job_id
            );

            return response()->json([
                'message' => 'Job ended successfully'
            ], 200);
        });
    }


    public function archiveJob()
    {
        //code to archive job
    }
}
