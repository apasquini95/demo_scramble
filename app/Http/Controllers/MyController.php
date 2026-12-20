<?php

namespace App\Http\Controllers;

use App\Http\Resources\MyResource;
use App\Models\MyModel;

class MyController extends Controller
{
    public function myHandler()
    {
        return new MyResource(MyModel::first());
    }
}
