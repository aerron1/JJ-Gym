<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id', 'name', 'gender', 'registration_date', 'contact_number',
    'address', 'plan', 'service', 'total_amount', 'payment_status'
];
public function attendances()
{
    return $this->hasMany(\App\Models\Attendance::class, 'member_id');
}
}
