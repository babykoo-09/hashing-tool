<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HashController extends Controller
{
    public function index()
    {
        return view('hash');
    }

    public function hash(Request $request)
    {
        $password = $request->password;
        $method = $request->method;
        $result = '';

        if ($method == 'bcrypt') {
            $result = Hash::make($password);
        } elseif ($method == 'argon2') {
            $result = password_hash($password, PASSWORD_ARGON2I);
        } elseif ($method == 'sha256') {
            $result = hash('sha256', $password);
        } elseif ($method == 'md5') {
            $result = md5($password);
        }

        return view('hash', compact('result', 'password', 'method'));
    }

    public function compare(Request $request)
    {
        $plain = $request->plain;
        $hashed = $request->hashed;

        $match = false;

        // khusus bcrypt & argon bisa pakai check
        if (Hash::check($plain, $hashed)) {
            $match = true;
        }

        return view('hash', [
            'compare_result' => $match,
            'plain' => $plain,
            'hashed' => $hashed
        ]);
    }
}
