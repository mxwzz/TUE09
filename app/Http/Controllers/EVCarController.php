<?php
namespace App\Http\Controllers;
use App\Models\EVCar;
use App\Models\Brand;
use Illuminate\Http\Request;

class EVCarController extends Controller {
    
    // แสดงผล
    public function index() {
        $evcars = EVCar::with('brand')->get();
        $brands = Brand::all(); // ส่งไปใช้ใน Dropdown หน้าเพิ่มข้อมูล
        return view('evcars.index', compact('evcars', 'brands'));
    }

    // บันทึกข้อมูล
    public function store(Request $request) {
        EVCar::create($request->all());
        return redirect('/')->with('success', 'บันทึกข้อมูลเรียบร้อย');
    }

    // แสดงหน้าแก้ไข
    public function edit($id) {
        $car = EVCar::find($id);
        $brands = Brand::all();
        return view('evcars.edit', compact('car', 'brands'));
    }

    // อัปเดตข้อมูล
    public function update(Request $request, $id) {
        $car = EVCar::find($id);
        $car->update($request->all());
        return redirect('/')->with('success', 'แก้ไขข้อมูลเรียบร้อย');
    }

    // ลบข้อมูล
    public function destroy($id) {
        EVCar::destroy($id);
        return redirect()->back()->with('success', 'ลบข้อมูลเรียบร้อย');
    }
}