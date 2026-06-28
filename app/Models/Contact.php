<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'company_id',
        'first_name',
        'last_name',
        'designation',
        'department',
        'email',
        'phone',
        'mobile',
        'whatsapp',
        'is_primary',
        'notes',
        'status',
        'created_by',
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_primary' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}