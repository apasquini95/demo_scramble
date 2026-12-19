<?php

namespace App\Http\Controllers;

use App\Http\Resources\MyOtherResource;
use App\Http\Resources\MyDeprecatedResource;
use App\Models\User;
use Illuminate\Http\Request;

class MyController extends Controller
{
    public function myHandler()
    {
        return new MyDeprecatedResource([]);
    }
}
