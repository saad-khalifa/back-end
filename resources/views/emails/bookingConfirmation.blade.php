<!-- resources/views/emails/bookingConfirmation.blade.php -->
<html>
<body>
    <h1>تأكيد الحجز</h1>
    <p>مرحبًا {{ $booking->passenger_name }}</p>
    <p>لقد تم تأكيد حجزك على الرحلة رقم {{ $booking->flight_id }}.</p>
    <p>تفاصيل الرحلة:</p>
    <ul>
        <li>الطيران: {{ $booking->flight->flight_number }}</li>
        <li>تاريخ المغادرة: {{ $booking->flight->departure_time }}</li>
        <li>العدد الإجمالي: {{ $booking->adults }} بالغ و{{ $booking->children }} طفل</li>
    </ul>
</body>
</html>
