<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class OperatorController extends Controller
{
    public function index()
    {
        $operators = [
            ['nama' => 'Rizky Pratama', 'email' => 'rizky.peron@siperon.id', 'shift' => 'Pagi', 'status' => 'aktif'],
            ['nama' => 'Dewi Anggraini', 'email' => 'dewi.peron@siperon.id', 'shift' => 'Siang', 'status' => 'aktif'],
            ['nama' => 'Fajar Nugroho', 'email' => 'fajar.peron@siperon.id', 'shift' => 'Malam', 'status' => 'nonaktif'],
        ];
        return view('admin.operator.index', compact('operators'));
    }
}