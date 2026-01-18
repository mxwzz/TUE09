<!DOCTYPE html>
<html>
<head>
    <title>EV Car Exam</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        .form-box { background: #f9f9f9; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>ระบบจัดการรถยนต์ไฟฟ้า (EV Car)</h2>

    <div class="form-box">
        <h3>เพิ่มข้อมูลใหม่</h3>
        <form action="{{ url('/save') }}" method="POST">
            @csrf
            รุ่นรถ: <input type="text" name="evc_model" required placeholder="เช่น Model Y">
            ปี: <input type="number" name="evc_year" required placeholder="2024">
            ราคา: <input type="number" name="evc_price" required>
            แบตเตอรี่: <input type="number" name="evc_battery" required>
            ยี่ห้อ: 
            <select name="evc_brd_id">
                @foreach($brands as $b)
                    <option value="{{ $b->id }}">{{ $b->brd_name }}</option>
                @endforeach
            </select>
            <button type="submit">บันทึก</button>
        </form>
    </div>

    <h3>รายการรถยนต์ไฟฟ้าทั้งหมด</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>รุ่น (Model)</th>
                <th>ปี (Year)</th>
                <th>ราคา (Price)</th>
                <th>แบตเตอรี่ (Battery)</th>
                <th>ยี่ห้อ (Brand)</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evcars as $car)
            <tr>
                <td>{{ $car->id }}</td>
                <td>{{ $car->evc_model }}</td>
                <td>{{ $car->evc_year }}</td>
                <td>{{ number_format($car->evc_price) }}</td>
                <td>{{ number_format($car->evc_battery) }}</td>
                <td>{{ $car->brand->brd_name ?? '-' }}</td>
                <td>
                    <a href="{{ url('/edit/'.$car->id) }}">แก้ไข</a> |
                    <a href="{{ url('/delete/'.$car->id) }}" onclick="return confirm('ยืนยันลบ?');">ลบ</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>