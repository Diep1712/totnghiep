<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViewController extends Controller
{
    public function addRoom() {
        return view('add room');
    }

    public function addUser() {
        return view('add user');
    }

    public function createMotel() {
        return view('create new motel');
    }

    public function editMotel() {
        return view('edit motel');
    }

    public function editRoom() {
        return view('edit room');
    }

    public function listMotel() {
        return view('list motel');
    }

    public function listAuthor() {
        return view('list of author');
    }

    public function listDelete() {
        return view('list+delete');
    }

    public function post() {
        return view('post');
    }

    public function favourite() {
        return view('favourite');
    }

    public function detail() {
        return view('detail');
    }

    public function welcome() {
        return view('welcome');
    }
}
