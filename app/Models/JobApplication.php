<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $table = 'job_applications';
    public $timestamps = false;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'subject',
        'job_role',
        'message',
        'resume_path',
        'resume_original_name',
        'ip_address',
        'user_agent',
        'created_at',
        'deleted_at',
        'deleted_by',
    ];
}
