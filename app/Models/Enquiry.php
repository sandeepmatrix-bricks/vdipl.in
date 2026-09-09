<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $table = 'enquiries';
    public $timestamps = false;

    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'service_name',
        'message',
        'ip_address',
        'user_agent',
        'created_at',
        'deleted_at',
        'deleted_by',
    ];
}
