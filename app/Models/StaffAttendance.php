<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    protected $table = 'staff_attendance';

    protected $fillable = [

        'booking_id',
        'staff_id',
        'latitude',
        'longitude',
        'check_in_time',
        'status'
    ];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
    public function attendance()
{
    $attendance = StaffAttendance::with([
        'staff',
        'booking'
    ])->latest()->get();

    return view(
        'manager.attendance',
        compact('attendance')
    );
}
}