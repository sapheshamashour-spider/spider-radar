<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\withHeadings;

class AttendanceExport implements FromCollection,withHeadings
{
    public function headings() : array {
        return[
                'emp_no',
                'ac_no',
                'no',
                'name',
                'auto_assign',
                'date',
                'timetable',
                'on_duty',
                'off_duty',
                'clock_in',
                'clock_out',
                'normal',
                'real_time',
                'late',
                'early',
                'absent',
                'on_time',
                'work_time',
                'exception',
                'must_c/in',
                'must_c/out',
                'department',
                'ndays',
                'weekend',
                'holiday',
                'att_time',
                'NDays_OT',
                'weekEnd-OT',
                'holiday-OT'


        ];
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect(Attendance::getAttendance());
    }
}
