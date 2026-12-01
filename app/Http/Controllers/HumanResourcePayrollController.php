<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HumanResourcePayrollController extends Controller
{

public function payroll(Request $request)
    {
       $age = $request->age;
       $message = "Your age is: " - $age;

       return response()->json([
           'age' => $age,
           'message' => $message,
       ]);
    }


    public function calculate(Request $request)
    {
        $type = $request->employmentType;
        $tier = $request->positionTier;
        $absent = $request->daysAbsent;
        $late = $request->minutesLate;
        $ot = $request->overtimeHours;

        if ($type == "COS") {
            $salary = 18000; $sss = 900; $ph = 0; $pi = 0; $tier = "None";
        } elseif ($type == "Regular" && $tier == "Junior") {
            $salary = 25000; $sss = 1125; $ph = 625; $pi = 200;
        } elseif ($type == "Regular" && $tier == "Senior") {
            $salary = 40000; $sss = 1800; $ph = 1000; $pi = 200;
        } else {
            return response()->json(['message' => 'Invalid employment type or position tier.'], 400);
        }

        $daily = $salary / 22;
        $hourly = $daily / 8;
        $lateDed = $hourly / 60 * $late;
        $absentDed = $daily * $absent;
        $otPay = $ot * $hourly * 1.25;
        $gross = $salary - $lateDed - $absentDed + $otPay;
        $ded = $sss + $ph + $pi;

        return response()->json([
            'daysAbsent' => $absent,
            'daysPresent' => 22 - $absent,
            'employmentType' => $type,
            'positionTier' => $tier,
            'baseSalary' => round($salary, 2),
            'dailyRate' => round($daily, 2),
            'hourlyRate' => round($hourly, 2),
            'lateDeduction' => round($lateDed, 2),
            'absentDeduction' => round($absentDed, 2),
            'overtimePay' => round($otPay, 2),
            'grossPay' => round($gross, 2),
            'sss' => $sss,
            'philHealth' => $ph,
            'pagIbig' => $pi,
            'totalDeductions' => $ded,
            'netPay' => round($gross - $ded, 2)
        ]);
    }
}