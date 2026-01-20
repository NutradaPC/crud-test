<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // 1. นำเข้า Model User
use Illuminate\Support\Facades\Hash; // 2. นำเข้า Hash สำหรับเข้ารหัสผ่าน

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * แสดงรายการ User และหน้าฟอร์ม (Read)
     */
    public function index()
    {
        // ดึงข้อมูล User ทั้งหมดจากฐานข้อมูล
        $users = User::all(); 
        
        // ส่งตัวแปร $users ไปที่ View 'users.index'
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // ไม่ต้องใช้ เพราะเราวางฟอร์มสร้างไว้ที่หน้า index แล้ว
    }

    /**
     * Store a newly created resource in storage.
     * บันทึก User ใหม่ (Create)
     */
    public function store(Request $request)
    {
        // 1. ตรวจสอบความถูกต้อง (Validation)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', // ห้ามซ้ำ
            'password' => 'required|min:6',
        ]);

        // 2. บันทึกลงฐานข้อมูล
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // ลบ Hash::make() ออก
        ]);

        // 3. ส่งกลับไปหน้าเดิมพร้อมข้อความแจ้งเตือน
        return redirect()->route('users.index')->with('success', 'เพิ่มผู้ใช้งานสำเร็จ');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // เอาไว้ดูรายละเอียดรายคน (ถ้าจำเป็น)
    }

    /**
     * Show the form for editing the specified resource.
     * แสดงหน้าแก้ไข (Edit Form)
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id); // ค้นหา User ถ้าไม่เจอจะแจ้ง 404
        return view('users.edit', compact('user')); // ต้องมีไฟล์ users/edit.blade.php
    }

    /**
     * Update the specified resource in storage.
     * อัปเดตข้อมูล (Update)
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // 1. Validate (สังเกตตรง email: unique จะยกเว้น id ของตัวเอง)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6', // อนุญาตให้ว่างได้ถ้าไม่เปลี่ยนรหัส
        ]);

        // 2. เตรียมข้อมูลอัปเดต
        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // ถ้ากรอกรหัสผ่านใหม่มา ให้ Hash และอัปเดตด้วย
        if ($request->filled('password')) {
            $data['password'] = $request->password; // ลบ Hash::make() ออก
        }

        // 3. สั่งอัปเดต
        $user->update($data);

        return redirect()->route('users.index')->with('success', 'อัปเดตข้อมูลสำเร็จ');
    }

    /**
     * Remove the specified resource from storage.
     * ลบข้อมูล (Delete)
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'ลบข้อมูลสำเร็จ');
    }
}