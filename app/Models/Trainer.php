<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'age', 'image', 'email', 'contact', 'specialization'];

    public $timestamps = false; // ✅ Disable timestamps

    /**
     * Relationship: Trainer has many attendance records
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Relationship: Trainer's current (active) attendance session
     * Returns attendance record where check_out_time is NULL (still checked in)
     */
    public function currentAttendance()
    {
        return $this->hasOne(Attendance::class)->whereNull('check_out_time');
    }

    /**
     * Attribute: Checks if trainer is currently checked in
     */
    public function getIsCheckedInAttribute()
    {
        return $this->currentAttendance()->exists();
    }
}
