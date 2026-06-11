<?php
include("conn.php");

// URL se movie name lo
$movie_name = urldecode($_GET['movie'] ?? 'The Dark Knight');

// DB se movie fetch karo
$query = mysqli_query($conn, "SELECT * FROM movies WHERE name='$movie_name'");
$movie = mysqli_fetch_assoc($query) ?: ['name' => $movie_name, 'poster' => 'default.jpg'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo $movie['name']; ?> - MyShow Style</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
    }
    
    .main-container {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        margin: 20px auto;
        max-width: 900px;
        overflow: hidden;
    }
    
    .movie-header {
        background: linear-gradient(45deg, #ff6b6b, #feca57);
        color: white;
        padding: 30px;
        text-align: center;
    }
    
    .movie-header img {
        width: 120px;
        height: 180px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        margin-bottom: 15px;
    }
    
    .seat-selector {
        padding: 40px;
        text-align: center;
    }
    
    .seat-counter {
        background: white;
        border: 3px solid #e9ecef;
        border-radius: 20px;
        padding: 30px;
        margin: 20px 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .counter-display {
        font-size: 4rem;
        font-weight: bold;
        color: #ff6b6b;
        margin: 20px 0;
        font-family: 'Courier New', monospace;
    }
    
    .counter-btn {
        width: 60px;
        height: 60px;
        border: none;
        border-radius: 50%;
        font-size: 24px;
        margin: 0 15px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .counter-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    
    .minus-btn { background: #ff6b6b; color: white; }
    .plus-btn { background: #51cf66; color: white; }
    
    .seat-type-selector {
        margin: 30px 0;
    }
    
    .seat-type-btn {
        flex: 1;
        padding: 15px 20px;
        margin: 0 10px;
        border: 3px solid #e9ecef;
        background: white;
        border-radius: 15px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 600;
    }
    
    .seat-type-btn.active {
        border-color: #ff6b6b;
        background: #ff6b6b;
        color: white;
        transform: translateY(-2px);
    }
    
    .price-display {
        background: linear-gradient(45deg, #51cf66, #40c057);
        color: white;
        padding: 20px;
        border-radius: 15px;
        margin: 20px 0;
        font-size: 1.3rem;
        font-weight: bold;
    }
    
    .book-now-btn {
        background: linear-gradient(45deg, #ff6b6b, #feca57);
        border: none;
        color: white;
        padding: 18px 40px;
        font-size: 1.2rem;
        font-weight: bold;
        border-radius: 50px;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 10px 30px rgba(255,107,107,0.4);
    }
    
    .book-now-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(255,107,107,0.6);
    }
    
    .user-details {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 15px;
        margin-top: 20px;
    }
    
    @media (max-width: 768px) {
        .seat-type-btn { margin: 5px 0; }
        .counter-btn { width: 50px; height: 50px; font-size: 20px; }
    }
    </style>
</head>

<body>
    <div class="main-container">
        <!-- Movie Header -->
        <div class="movie-header">
            <img src="movie_img/<?php echo $movie['poster']; ?>" alt="<?php echo $movie['name']; ?>">
            <h1><?php echo $movie['name']; ?></h1>
            <p style="font-size: 1.1rem; opacity: 0.9;">
                <i class="fas fa-clock"></i> <?php echo $movie['duration'] ?? '2h 30m'; ?> | 
                <i class="fas fa-globe"></i> <?php echo $movie['language'] ?? 'Hindi'; ?>
            </p>
        </div>

        <!-- Seat Selector -->
        <div class="seat-selector">
            <h3 style="color: #333; margin-bottom: 10px;">
                <i class="fas fa-chair"></i> Select Number of Seats
            </h3>
            
            <!-- Seat Counter -->
            <div class="seat-counter">
                <div class="counter-display" id="seatCount">1</div>
                <button class="counter-btn minus-btn" onclick="changeSeats(-1)">−</button>
                <button class="counter-btn plus-btn" onclick="changeSeats(1)">+</button>
                <p style="margin: 10px 0 0 0; color: #666; font-size: 1.1rem;">
                    Tickets Selected: <span id="ticketCount">1</span>
                </p>
            </div>

            <!-- Seat Type -->
            <div class="seat-type-selector d-flex">
                <div class="seat-type-btn active" onclick="selectSeatType('silver')">
                    <i class="fas fa-medal" style="color: #c0c0c0;"></i><br>Silver<br><small>₹150</small>
                </div>
                <div class="seat-type-btn" onclick="selectSeatType('gold')">
                    <i class="fas fa-medal" style="color: #ffd700;"></i><br>Gold<br><small>₹250</small>
                </div>
                <div class="seat-type-btn" onclick="selectSeatType('platinum')">
                    <i class="fas fa-crown" style="color: #e5e4e2;"></i><br>Platinum<br><small>₹350</small>
                </div>
            </div>

            <!-- Price Display -->
            <div class="price-display">
                <i class="fas fa-rupee-sign"></i> Total: <span id="totalPrice">₹150</span>
            </div>

            <!-- Quick User Details -->
            <div class="user-details">
                <h5><i class="fas fa-user"></i> Quick Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="userName" placeholder="Your Name *" required>
                    </div>
                    <div class="col-md-6">
                        <input type="tel" class="form-control" id="phone" placeholder="Phone Number *" required>
                    </div>
                </div>
            </div>

            <!-- Book Button -->
            <button class="book-now-btn mt-4" onclick="confirmBooking()">
                <i class="fas fa-ticket-alt"></i> Book Now & Pay
            </button>
        </div>
    </div>

    <script>
    let seatCount = 1;
    let seatType = 'silver';
    const prices = { silver: 150, gold: 250, platinum: 350 };

    function changeSeats(change) {
        seatCount = Math.max(1, Math.min(10, seatCount + change));
        updateDisplay();
    }

    function selectSeatType(type) {
        seatType = type;
        document.querySelectorAll('.seat-type-btn').forEach(btn => btn.classList.remove('active'));
        event.target.closest('.seat-type-btn').classList.add('active');
        updateDisplay();
    }

    function updateDisplay() {
        document.getElementById('seatCount').textContent = seatCount;
        document.getElementById('ticketCount').textContent = seatCount;
        document.getElementById('totalPrice').textContent = '₹' + (seatCount * prices[seatType]);
    }

    function confirmBooking() {
        const userName = document.getElementById('userName').value;
        const phone = document.getElementById('phone').value;
        
        if (!userName || !phone || !/^\d{10}$/.test(phone.replace(/\D/g, ''))) {
            alert('Please enter valid name and 10-digit phone number!');
            return;
        }

        // POST data to confirm_booking.php
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'confirm_booking.php';

        // Hidden inputs
        const inputs = [
            {name: 'movie_name', value: '<?php echo $movie["name"]; ?>'},
            {name: 'seats_count', value: seatCount},
            {name: 'seat_type', value: seatType},
            {name: 'total_amount', value: seatCount * prices[seatType]},
            {name: 'user_name', value: userName},
            {name: 'phone', value: phone}
        ];

        inputs.forEach(data => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = data.name;
            input.value = data.value;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
    }

    // Initialize
    updateDisplay();
    </script>
</head>
</body>
</html>