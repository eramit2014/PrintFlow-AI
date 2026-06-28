<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'company_code',
        'company_name',
        'company_type',
        'email',
        'phone',
        'website',
        'vat_number',
        'billing_address',
        'delivery_address',
        'country',
        'status',
        'created_by'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];


    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}