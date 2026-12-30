<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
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
        // $x = $this->foo();
        // echo $x;
        // echo $this->name;
        // return view('todo.index');

        return Todo::all();
    }

    public function detail($id)
    {
        return view('todo.detail', ['id' => $id]);
    }

    public function add()
    {
        $item = new Todo();
        $item->title = "Test";
        $item->description = "This is a test item";
        $item->status = "in_progress";
        $item->save();
    }

    public function show($id)
    {
        $item = Todo::findOrFail($id);

        return $item;
    }

    public function update($id)
    {
        $item = Todo::findOrFail($id);
    }
}
