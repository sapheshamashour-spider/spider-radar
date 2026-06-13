<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AttendanceImport implements ToModel,WithHeadingRow
{

    /**
    * @return \Illuminate\Support\Collection
    */
    public function model(array $row)
    {

        // dd($row);
        return new Attendance([


            'emp_no'=>$row['emp_no'],
            'ac_no'=>$row['ac_no'],
            'no'=>$row['no'],
            'name'=>$row['name'],
            'auto_assign'=>$row['auto_assign'],
            'date'=>$row['date'],
            'timetable'=>$row['timetable'],
            'on_duty'=>$row['on_duty'],
            'off_duty'=>$row['off_duty'],
            'clock_in'=>$row['clock_in'],
            'clock_out'=>$row['clock_out'],
            'normal'=>$row['normal'],
            'real_time'=>$row['real_time'],
            'late'=>$row['late'],
            'early'=>$row['early'],
            'absent'=>$row['absent'],
            'on_time'=>$row['ot_time'],
            'work_time'=>$row['work_time'],
            'exception'=>$row['exception'],
            'must_c/in'=>$row['must_cin'],
            'must_c/out'=>$row['must_cout'],
            'department'=>$row['department'],
            'ndays'=>$row['ndays'],
            'weekend'=>$row['weekend'],
            'holiday'=>$row['holiday'],
            'att_time'=>$row['att_time'],
            'NDays_OT'=>$row['ndays_ot'],
            'weekEnd_OT'=>$row['weekend_ot'],
            'holiday_OT'=>$row['holiday_ot'],







        ]);
    }
}




// "emp_no" => 2
// "ac_no" => 1
// "no" => 1
// "name" => "sharkawy"
// "auto_assign" => null
// "date" => 45295
// "timetable" => "Daytime"
// "on_duty" => 0.41666666666667
// "off_duty" => 0.75
// "clock_in" => null
// "clock_out" => null
// "normal" => 1
// "real_time" => null
// "late" => null
// "early" => null
// "absent" => true
// "ot_time" => null
// "work_time" => null
// "exception" => null
// "must_cin" => true
// "must_cout" => true
// "department" => "OUR COMPANY"
// "ndays" => null
// "weekend" => null
// "holiday" => null
// "att_time" => null
// "ndays_ot" => null
// "weekend_ot" => null
// "holiday_ot" => null