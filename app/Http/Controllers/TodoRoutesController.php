<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TodoRoutesController extends Controller
{
    protected $name;

    private function foo()
    {
        return "this is only accessible inside this class";
    }

    public function __construct()
    {
        $this->name = "test";
    }

    public function index()
    {
        $x = $this->foo();
        echo $x;
        echo $this->name;
        return view('todo.index');
    }

    public function detail($id)
    {
        return view('todo.detail', ['id' => $id]);
    }
}
