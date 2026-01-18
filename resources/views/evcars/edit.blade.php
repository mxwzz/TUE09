<!DOCTYPE html>
<html>
<head>
    <title>Edit EV Car</title>
</head>
<body style="padding:20px; font-family:sans-serif;">
    <h2>แก้ไขข้อมูลรถยนต์</h2>
    <form action="{{ url('/update/'.$car->id) }}" method="POST">
        @csrf
        <p>รุ่น: <input type="text" name="evc_model" value="{{ $car->evc_model }}"></p>
        <p>ปี: <input type="number" name="evc_year" value="{{ $car->evc_year }}"></p>
        <p>ราคา: <input type="number" name="evc_price" value="{{ $car->evc_price }}"></p>
        <p>แบตเตอรี่: <input type="number" name="evc_battery" value="{{ $car->evc_battery }}"></p>
        <p>ยี่ห้อ: 
            <select name="evc_brd_id">
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ $car->evc_brd_id == $b->id ? 'selected' : '' }}>
                        {{ $b->brd_name }}
                    </option>
                @endforeach
            </select>
        </p>
        <button type="submit">อัปเดตข้อมูล</button>
        <a href="{{ url('/') }}">ยกเลิก</a>
    </form>
</body>
</html>