<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $name = 'Nguyen Van A';
        $age = 20;
        $school = 'Đại học CNTT';

        return view('welcome', compact('name', 'age', 'school'));
    }

    public function multiplication($n)
    {
        if (!is_numeric($n) || $n <= 0) {
            return view('multiplication', [
                'error' => 'Giá trị nhập vào không hợp lệ. Vui lòng nhập số nguyên dương.'
            ]);
        }

        return view('multiplication', [
            'n' => (int)$n
        ]);
    }
}

