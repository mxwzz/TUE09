<!DOCTYPE html>
<html>
<head>
    <title>EV Car Exam</title>
</head>
<body>
    <h1>รายการรถยนต์ไฟฟ้า</h1>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>รุ่น (Model)</th>
                <th>ปี</th>
                <th>ราคา</th>
                <th>แบตเตอรี่</th>
                <th>ยี่ห้อ</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evcars as $car)
            <tr>
                <td>{{ $car->id }}</td>
                <td>{{ $car->evc_mod }}</td>
                <td>{{ $car->evc_year }}</td>
                <td>{{ number_format($car->evc_price) }}</td>
                <td>{{ number_format($car->evc_battery) }}</td>
                <td>{{ $car->brand->brd_name }}</td>
                <td>
                    <a href="{{ url('/delete/'.$car->id) }}">ลบ</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>