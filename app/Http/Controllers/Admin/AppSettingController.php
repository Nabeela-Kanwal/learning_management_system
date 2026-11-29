<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AppSettingController extends Controller
{
    public function index()
    {
        return view('admin.setting.index');
    }
}
