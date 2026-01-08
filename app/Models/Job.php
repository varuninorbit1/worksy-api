<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    /**
     * Table name
     */
    protected $table = 'jobs';

    /**
     * Primary key
     */
    protected $primaryKey = 'job_id';

    /**
     * Auto incrementing primary key
     */
    public $incrementing = true;

    /**
     * Key type
     */
    protected $keyType = 'int';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'customer_id',
        'worker_id',
        'category',
        'status',
    ];

    /**
     * Timestamps enabled
     */
    public $timestamps = true;
}
