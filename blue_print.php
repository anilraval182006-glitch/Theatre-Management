<?php
include("conn.php");

// Current movie name set karo (URL se ya hardcoded)
$movie_name = $_GET['movie'] ?? 'Avengers: Endgame';

// Bookings fetch karo specific movie ke liye
$sql = "SELECT * FROM `bookings` WHERE movie_name='$movie_name' ORDER BY booking_time DESC";
$query = mysqli_query($conn, $sql);
$bookings = [];
while($row = mysqli_fetch_assoc($query)) {
    $bookings[] = $row;
}
?>

<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎬 <?php echo $movie_name; ?> - Seat Booking</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; padding: 20px;
        }
        .container {
            max-width: 1200px; margin: 0 auto;
            background: rgba(255,255,255,0.95); border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden;
        }
        .header {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white; padding: 30px; text-align: center;
        }
        .header h1 { font-size: 2.5em; margin-bottom: 10px; }
        .movie-info { background: #f8f9fa; padding: 20px; border-bottom: 1px solid #eee; }
        .theater-section { padding: 30px; }
        .theater-title { font-size: 1.8em; color: #333; margin-bottom: 20px; text-align: center; }
        .seats-container { max-width: 800px; margin: 0 auto; }
        .screen {
            background: #333; color: white; text-align: center;
            padding: 20px; margin-bottom: 30px; border-radius: 10px;
            font-size: 1.2em; transform: perspective(500px) rotateX(5deg);
        }
        .seats-grid {
            display: grid; grid-template-columns: repeat(10, 1fr);
            gap: 10px; margin-bottom: 30px;
        }
        .seat {
            width: 50px; height: 50px; border-radius: 10px;
            border: 2px solid #ddd; background: white; cursor: pointer;
            transition: all 0.3s ease; display: flex; align-items: center;
            justify-content: center; font-weight: bold; font-size: 12px;
        }
        .seat.available { background: #4CAF50; color: white; border-color: #45a049; }
        .seat.selected { background: #ff9800; border-color: #f57c00; transform: scale(1.1); }
        .seat.booked { background: #9C27B0; color: white; border-color: #7B1FA2; cursor: not-allowed; }
        .seat:hover:not(.booked):not(.selected) { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .summary { background: #f8f9fa; padding: 25px; border-radius: 15px; margin: 20px 0; }
        .summary h3 { color: #333; margin-bottom: 15px; }
        .selected-seats { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .seat-tag { background: #ff9800; color: white; padding: 8px 15px; border-radius: 20px; font-weight: bold; }
        .total-price { font-size: 1.5em; font-weight: bold; color: #2c3e50; }
        .user-form { background: #e3f2fd; padding: 20px; border-radius: 15px; margin-bottom: 20px; }
        .form-group { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px; }
        .form-group input { padding: 12px; border: 2px solid #ddd; border-radius: 10px; font-size: 16px; flex: 1; min-width: 200px; }
        .action-buttons { display: flex; gap: 20px; justify-content: center; margin-top: 30px; }
        .btn { padding: 15px 40px; border: none; border-radius: 50px; font-size: 1.1em; font-weight: bold; cursor: pointer; transition: all 0.3s ease; min-width: 150px; }
        .btn-confirm { background: linear-gradient(45deg, #4CAF50, #45a049); color: white; }
        .btn-cancel { background: linear-gradient(45deg, #f44336, #d32f2f); color: white; }
        .btn-load { background: linear-gradient(45deg, #2196F3, #1976D2); color: white; }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .legend { display: flex; justify-content: center; gap: 30px; margin: 20px 0; flex-wrap: wrap; }
        .legend-item { display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .legend-color { width: 30px; height: 30px; border-radius: 5px; border: 2px solid #333; }
        .success-msg, .error-msg { padding: 15px; border-radius: 10px; margin: 20px 0; display: none; }
        .success-msg { background: #d4edda; color: #155724; }
        .error-msg { background: #f8d7da; color: #721c24; }
        @media (max-width: 768px) {
            .seats-grid { grid-template-columns: repeat(5, 1fr); gap: 8px; }
            .seat { width: 45px; height: 45px; font-size: 10px; }
            .action-buttons { flex-direction: column; }
            .form-group { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎬 <?php echo $movie_name; ?></h1>
            <p>3D | 7:30 PM | 15 Dec 2024 | PVR Premium</p>
        </div>

        <div class="movie-info">
            <h3>🎥 Movie Details</h3>
            <p><strong>Duration:</strong> 2h 58m | <strong>Language:</strong> Hindi | <strong>Total Bookings:</strong> <?php echo count($bookings); ?></p>
        </div>

        <!-- Messages -->
        <div id="successMsg" class="success-msg"></div>
        <div id="errorMsg" class="error-msg"></div>

        <!-- User Details Form -->
        <div class="user-form">
            <h3>👤 Your Details</h3>
            <form id="userForm">
                <div class="form-group">
                    <input type="text" id="userName" placeholder="Your Name *" required>
                    <input type="email" id="userEmail" placeholder="Email *" required>
                    <input type="tel" id="userPhone" placeholder="Phone *" required>
                </div>
            </form>
        </div>

        <div class="theater-section">
            <h2 class="theater-title">Select Your Seats (50 Seats Total)</h2>
            
            <div class="screen">📺 MOVIE SCREEN 📺</div>
            
            <div class="seats-container">
                <div class="seats-grid" id="seatsGrid"></div>
                
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-color" style="background: #4CAF50;"></div><span>Available</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #ff9800;"></div><span>Your Selection</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #9C27B0;"></div><span>Already Booked</span>
                    </div>
                </div>
            </div>

            <div class="summary" id="summary">
                <h3>📋 Booking Summary</h3>
                <div class="selected-seats" id="selectedSeats"></div>
                <div class="total-price" id="totalPrice">Total: ₹0</div>
                <p id="seatsCount">Seats Selected: 0</p>
            </div>

            <div class="action-buttons">
                <button class="btn btn-load" onclick="loadBookings()">🔄 Refresh Seats</button>
                <button class="btn btn-confirm" onclick="confirmBooking()">✅ Book Seats</button>
                <button class="btn btn-cancel" onclick="cancelBooking()">❌ Clear Selection</button>
            </div>
        </div>
    </div>

    <script>
        const totalSeats = 50;
        const seatsPerRow = 10;
        let selectedSeats = [];
        let bookedSeats = new Set();
        const seatPrice = 250;
        const movieName = '<?php echo $movie_name; ?>';

        function showMessage(msg, isSuccess = true) {
            const successMsg = document.getElementById('successMsg');
            const errorMsg = document.getElementById('errorMsg');
            
            if (isSuccess) {
                successMsg.textContent = msg;
                successMsg.style.display = 'block';
                errorMsg.style.display = 'none';
            } else {
                errorMsg.textContent = msg;
                errorMsg.style.display = 'block';
                successMsg.style.display = 'none';
            }
            setTimeout(() => {
                successMsg.style.display = 'none';
                errorMsg.style.display = 'none';
            }, 4000);
        }

        function initSeats() {
            const seatsGrid = document.getElementById('seatsGrid');
            seatsGrid.innerHTML = '';
            
            for (let i = 0; i < totalSeats; i++) {
                const seat = document.createElement('div');
                seat.className = 'seat available';
                seat.dataset.seatId = i;
                seat.dataset.seatNumber = `A${Math.floor(i / seatsPerRow) + 1}${String((i % seatsPerRow) + 1).padStart(2, '0')}`;
                seat.textContent = seat.dataset.seatNumber;
                seat.addEventListener('click', () => toggleSeat(seat));
                seatsGrid.appendChild(seat);
            }
            loadBookings();
        }

        function loadBookings() {
            // PHP se already bookings load ho gaye hain
            <?php foreach($bookings as $booking): ?>
                <?php 
                $seatsArray = explode(',', $booking['seats']);
                foreach($seatsArray as $seatNumber): 
                ?>
                    const seatElement<?php echo $seatNumber; ?> = document.querySelector(`[data-seat-number="<?php echo trim($seatNumber); ?>"]`);
                    if (seatElement<?php echo $seatNumber; ?>) {
                        seatElement<?php echo $seatNumber; ?>.classList.remove('available', 'selected');
                        seatElement<?php echo $seatNumber; ?>.classList.add('booked');
                        seatElement<?php echo $seatNumber; ?>.title = `Booked by: <?php echo $booking['user_name']; ?>`;
                        bookedSeats.add("<?php echo trim($seatNumber); ?>");
                    }
                <?php endforeach; ?>
            <?php endforeach; ?>

            // Reset selected booked seats
            selectedSeats = selectedSeats.filter(id => {
                const seat = document.querySelector(`[data-seat-id="${id}"]`);
                if (seat && seat.classList.contains('booked')) {
                    seat.classList.remove('selected');
                    seat.classList.add('available');
                    return false;
                }
                return true;
            });
            
            updateSummary();
            showMessage('✅ Latest bookings loaded!');
        }

        function toggleSeat(seat) {
            if (seat.classList.contains('booked')) {
                showMessage('❌ यह seat पहले से booked है!');
                return;
            }

            if (seat.classList.contains('selected')) {
                seat.classList.remove('selected');
                seat.classList.add('available');
                selectedSeats = selectedSeats.filter(id => id !== seat.dataset.seatId);
            } else {
                seat.classList.remove('available');
                seat.classList.add('selected');
                selectedSeats.push(seat.dataset.seatId);
            }
            updateSummary();
        }

        function updateSummary() {
            const selectedSeatsEl = document.getElementById('selectedSeats');
            const totalPriceEl = document.getElementById('totalPrice');
            const seatsCountEl = document.getElementById('seatsCount');

            selectedSeatsEl.innerHTML = '';
            if (selectedSeats.length === 0) {
                seatsCountEl.textContent = 'Seats Selected: 0';
                totalPriceEl.textContent = 'Total: ₹0';
                return;
            }

            selectedSeats.forEach(seatId => {
                const seatElement = document.querySelector(`[data-seat-id="${seatId}"]`);
                const tag = document.createElement('span');
                tag.className = 'seat-tag';
                tag.textContent = seatElement.textContent;
                selectedSeatsEl.appendChild(tag);
            });

            const total = selectedSeats.length * seatPrice;
            seatsCountEl.textContent = `Seats Selected: ${selectedSeats.length}`;
            totalPriceEl.textContent = `Total: ₹${total}`;
        }

        function confirmBooking() {
            const userName = document.getElementById('userName').value.trim();
            const userEmail = document.getElementById('userEmail').value.trim();
            const userPhone = document.getElementById('userPhone').value.trim();

            if (!userName || !userEmail || !userPhone) {
                showMessage('❌ सभी fields भरें!', false);
                return;
            }

            if (selectedSeats.length === 0) {
                showMessage('❌ कम से कम 1 seat select करें!', false);
                return;
            }

            const seatNumbers = selectedSeats.map(id => 
                document.querySelector(`[data-seat-id="${id}"]`).dataset.seatNumber
            ).join(',');

            const totalAmount = selectedSeats.length * seatPrice;
            
            if (!confirm(`Confirm Booking\n\nMovie: ${movieName}\nName: ${userName}\nSeats: ${seatNumbers}\nTotal: ₹${totalAmount}`)) {
                return;
            }

            // Form submit to confirm_booking.php
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'confirm_booking.php';
            
            const inputs = [
                {name: 'movie_name', value: movieName},
                {name: 'date', value: '2024-12-15'},
                {name: 'time', value: '19:30'},
                {name: 'seats_count', value: selectedSeats.length},
                {name: 'seats', value: seatNumbers},
                {name: 'seat_type', value: 'Premium'},
                {name: 'total_amount', value: totalAmount},
                {name: 'user_name', value: userName},
                {name: 'email', value: userEmail},
                {name: 'phone', value: userPhone}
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

        function cancelBooking() {
            if (selectedSeats.length === 0) {
                showMessage('❌ कोई seats selected नहीं हैं!', false);
                return;
            }
            if (confirm('Clear all selections?')) {
                selectedSeats.forEach(seatId => {
                    const seat = document.querySelector(`[data-seat-id="${seatId}"]`);
                    seat.classList.remove('selected');
                    seat.classList.add('available');
                });
                selectedSeats = [];
                updateSummary();
                showMessage('✅ Selection cleared!');
            }
        }

        window.onload = initSeats;
    </script>
</body>
</html>