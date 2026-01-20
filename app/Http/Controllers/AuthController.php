<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // แก้จาก Hush เป็น Hash
use App\Models\User;

class AuthController extends Controller
{
    // ฟังก์ชัน Login
    function login(Request $req)
    {
        // 1. ตรวจสอบข้อมูลเบื้องต้น
        $credentials = $req->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. พยายาม Login
        if (Auth::attempt($credentials)) {
            $req->session()->regenerate(); // ป้องกัน Session Fixation
            return redirect()->intended('/'); // ไปหน้าแรก หรือหน้าที่พยายามเข้าก่อนหน้านี้
        }

        // 3. ถ้า Login ไม่ผ่าน ให้ส่งกลับไปหน้าเดิมพร้อม error
        return back()->withErrors([
            'email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
        ])->withInput(); // ส่งค่า input กลับไปด้วย (ยกเว้น password)
    }

    // ฟังก์ชัน Logout
    function logout(Request $req)
    {
        Auth::logout(); // เคลียร์ User ที่ Authenticated
        $req->session()->invalidate(); // เคลียร์ Session ID
        $req->session()->regenerateToken(); // สร้าง Token ใหม่ป้องกัน CSRF
        
        return redirect('/login'); // กลับไปหน้า Login
    }

    // ฟังก์ชัน Register (เติมให้แล้ว)
    function register(Request $req)
    {
        // 1. ตรวจสอบข้อมูล (Validate)
        $req->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', // ห้ามอีเมลซ้ำ
            'password' => 'required|min:6|confirmed', // ต้องมี field password_confirmation ในฟอร์ม
        ]);

        // 2. สร้าง User ใหม่
        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => $req->password, // ลบ Hash::make() ออก ส่งค่าไปตรงๆ เลย
        ]);

        // 3. หลังจากสมัครเสร็จ จะให้ Login เลย หรือส่งไปหน้า Login ก็ได้
        // กรณีนี้ส่งไปหน้า Login พร้อมข้อความแจ้งเตือน
        return redirect('/login')->with('success', 'สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ');
    }
}