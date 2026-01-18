<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EVCar extends Model {
    use HasFactory;
    
    protected $table = 'evcars'; // กำหนดชื่อตารางให้ชัดเจน
    
    // กำหนดฟิลด์ให้ครบ ไม่งั้นจะ Error ตอนบันทึก
    protected $fillable = [
        'evc_model', 
        'evc_year', 
        'evc_price', 
        'evc_battery', 
        'evc_brd_id'
    ];

    // สร้างความสัมพันธ์กับตาราง Brand
    public function brand() {
        return $this->belongsTo(Brand::class, 'evc_brd_id', 'id');
    }
}