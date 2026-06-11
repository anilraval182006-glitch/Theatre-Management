<?php
include("conn.php");

if(isset($_POST) && !empty($_POST)){

    // Form data (Aapke booking page se match karo)
    $movie_name = mysqli_real_escape_string($conn, $_POST['movie_name']);
    $seats      = mysqli_real_escape_string($conn, $_POST['seats_count']);  // ✅ seats_count
    $seat_type  = mysqli_real_escape_string($conn, $_POST['seat_type']);
    $user_name  = mysqli_real_escape_string($conn, $_POST['user_name']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    
    // Missing fields ke liye default values
    $date       = mysqli_real_escape_string($conn, $_POST['date'] ?? date('Y-m-d'));
    $time       = mysqli_real_escape_string($conn, $_POST['time'] ?? '18:00');
    $email      = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    
    // Total price (Aapke booking page se already calculated)
    $total_price = mysqli_real_escape_string($conn, $_POST['total_amount']); // ✅ Already calculated

    // Booking time
    $booking_time = date("Y-m-d H:i:s");

    // Insert query
    $sql = "INSERT INTO `bookings`(`movie_name`, `date`, `time`, `seats`, `seat_type`, `user_name`, `email`, `phone`, `total_price`, `booking_time`) 
            VALUES ('$movie_name','$date','$time','$seats','$seat_type','$user_name','$email','$phone','$total_price','$booking_time')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('🎉 Booking Successful!\\nBooking ID: " . mysqli_insert_id($conn) . "');
                window.location='blue_print.php';
              </script>";
    } else {
        echo "<script>alert('❌ Booking Failed!\\nError: " . mysqli_error($conn) . "');</script>";
    }
} else {
    echo "<script>alert('❌ No data received!'); window.history.back();</script>";
}
?>