<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد حجز الفندق</title>
</head>
<body>
    <h2>مرحباً، {{ $hotelBooking->passenger_name }}!</h2>
    <p>تم تأكيد حجزك في الفندق بنجاح. إليك تفاصيل الحجز:</p>
    <ul>
        <li><strong>اسم الفندق:</strong> {{ $hotelBooking->hotel->name }}</li>
        <li><strong>تاريخ الوصول:</strong> {{ $hotelBooking->check_in_date }}</li>
        <li><strong>تاريخ المغادرة:</strong> {{ $hotelBooking->check_out_date }}</li>
        <li><strong>عدد الضيوف:</strong> {{ $hotelBooking->number_of_guests }}</li>
        <li><strong>السعر الإجمالي:</strong> {{ $hotelBooking->total_price }} USD</li>
    </ul>
    <p>شكراً لاختيارك خدماتنا!</p>
</body>
</html>
