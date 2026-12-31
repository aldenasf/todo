<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function add(Request $request)
    {
        $item = new Todo();
        $item->title = $request->title;
        $item->description = $request->description;
        $item->status = $request->status;
        $item->save();

        return back(201);
    }
}
