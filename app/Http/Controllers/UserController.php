<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {

        $data = array(
        'title'         => 'Data user',
        'menuAdminUser' => 'active',
        'user'          => User::get(),
    );

        return view('admin.user.index', $data);
    }
    public function create()
    {

        $data = array(
        'title'         => 'Tambah Data user',
        'menuAdminUser' => 'active',
    );

        return view('admin.user.create', $data);
    }

    public function store(Request $request){
$request->validate([
    'nama'  => 'required',
    'email' => 'required|unique:users,email',
    'jabatan' => 'required',
    'password' => 'required|confirmed|min:8',
],[
    'nama.required' => 'Name Tidak Boleh Kosong',
    'email.required' => 'Email Tidak Boleh Kosong',
    'email.unique'  => 'Email Sudah Ada',
    'jabatan.required' => 'Jabatan Harus Dipilih',
    'password.required' => 'Password Tidak Boleh Kosong',
    'password.confirmed' => 'Konfirmasi Password Tidak Sama',
    'password.min' => 'Password Minimal 8 Karakter',
]);

    }
}
