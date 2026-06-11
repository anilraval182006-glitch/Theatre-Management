<?php

session_start();
include("conn.php");


$query = "SELECT * FROM movies";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMax - Theatre Management System</title>
    <!-- Google Fonts for Professional Look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
    /* =========================================
           1. CSS VARIABLES & RESET
           ========================================= */
    :root {
        --bg-dark: #121212;
        --bg-card: #1e1e1e;
        --primary: #e50914;
        /* Netflix Red / Cinema Red */
        --accent: #ffd700;
        /* Gold */
        --text-light: #ffffff;
        --text-gray: #b3b3b3;
        --seat-avail: #444;
        --seat-selected: #e50914;
        --seat-occupied: #666;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background-color: var(--bg-dark);
        color: var(--text-light);
        line-height: 1.6;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    ul {
        list-style: none;
    }

    /* =========================================
           2. NAVIGATION BAR
           ========================================= */
    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 5%;
        background-color: rgba(0, 0, 0, 0.9);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 1px solid #333;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary);
        letter-spacing: 1px;
    }

    .nav-links {
        display: flex;
        gap: 30px;
    }

    .nav-links a {
        font-size: 1rem;
        font-weight: 500;
        transition: color 0.3s;
    }

    .nav-links a:hover {
        color: var(--primary);
    }

    .btn-login {
        padding: 8px 20px;
        background: var(--primary);
        border-radius: 4px;
        font-weight: 600;
    }

    /* =========================================
           3. HERO SECTION
           ========================================= */
    .hero {
        height: 80vh;
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 20px;
    }

    .hero h1 {
        font-size: 3.5rem;
        margin-bottom: 20px;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
    }

    .hero p {
        font-size: 1.2rem;
        color: var(--text-gray);
        max-width: 600px;
        margin-bottom: 30px;
    }

    .cta-btn {
        padding: 15px 40px;
        background: var(--primary);
        color: white;
        font-size: 1.1rem;
        border-radius: 5px;
        transition: transform 0.3s;
    }

    .cta-btn:hover {
        transform: scale(1.05);
        background: #ff0f1f;
    }

    /* =========================================
           4. MOVIES SECTION
           ========================================= */
    .container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .section-title {
        font-size: 2rem;
        margin-bottom: 30px;
        border-left: 5px solid var(--primary);
        padding-left: 15px;
    }

    .movie-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }

    .movie-card {
        background: var(--bg-card);
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.3s;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .movie-card:hover {
        transform: translateY(-10px);
    }

    .movie-poster {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .movie-info {
        padding: 20px;
    }

    .movie-info h3 {
        font-size: 1.2rem;
        margin-bottom: 10px;
    }

    .movie-meta {
        display: flex;
        justify-content: space-between;
        color: var(--text-gray);
        font-size: 0.9rem;
        margin-bottom: 15px;
    }

    .book-btn {
        display: block;
        width: 100%;
        padding: 10px;
        background: transparent;
        border: 2px solid var(--primary);
        color: var(--primary);
        text-align: center;
        border-radius: 5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .book-btn:hover {
        background: var(--primary);
        color: white;
    }

    /* =========================================
           5. SEAT SELECTION (Booking Interface)
           ========================================= */
    .booking-section {
        background: var(--bg-card);
        padding: 50px 20px;
        text-align: center;
        margin-top: 50px;
    }

    .screen {
        width: 70%;
        height: 100px;
        background: #fff;
        margin: 20px auto 40px;
        transform: rotateX(-45deg);
        box-shadow: 0 3px 10px rgba(255, 255, 255, 0.7);
        border-radius: 10px;
    }

    .showcase {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 30px;
        font-size: 0.9rem;
    }

    .showcase li {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .showcase span {
        width: 20px;
        height: 20px;
        border-radius: 5px;
        display: inline-block;
    }

    .seat {
        background: var(--seat-avail);
        height: 25px;
        width: 30px;
        margin: 5px;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        cursor: pointer;
        transition: 0.2s;
    }

    .seat.selected {
        background: var(--seat-selected);
    }

    .seat.occupied {
        background: var(--seat-occupied);
        cursor: not-allowed;
    }

    .seat-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        max-width: 600px;
        margin: 0 auto;
    }

    .row {
        display: flex;
        justify-content: center;
        margin-bottom: 10px;
    }

    .total-price {
        margin-top: 30px;
        font-size: 1.5rem;
        color: var(--accent);
    }

    /* =========================================
           6. FOOTER
           ========================================= */
    footer {
        background: #000;
        padding: 30px;
        text-align: center;
        margin-top: 50px;
        color: var(--text-gray);
    }

    /* =========================================
           7. RESPONSIVE DESIGN
           ========================================= */
    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }

        .nav-links {
            display: none;
        }

        /* Mobile Menu Logic needed */
        .screen {
            width: 90%;
        }

        .seat {
            width: 20px;
            height: 20px;
        }
    }


    /* Grid Layout */
.movie-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 25px;
}

/* Card */
.movie-card {
    background: #111827;
    border-radius: 15px;
    overflow: hidden;
    color: white;
    display: flex;
    flex-direction: column;
    height: 100%; /* important */
    min-height: 380px; /* fixed height */
    transition: 0.3s;
}

.movie-card:hover {
    transform: translateY(-5px);
}

/* Poster */
.movie-poster {
    width: 100%;
    height: 250px; /* fixed image height */
    object-fit: cover; /* crop properly */
}

/* Info */
.movie-info {
    padding: 15px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

/* Title */
.movie-info h3 {
    font-size: 18px;
    margin-bottom: 8px;
}

/* Meta */
.movie-meta {
    font-size: 14px;
    color: #9ca3af;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
}

/* Button */
.book-btn {
    margin-top: auto; /* pushes button to bottom */
    padding: 10px;
    background: #3b82f6;
    border: none;
    color: white;
    border-radius: 8px;
    cursor: pointer;
}

.book-btn:hover {
    background: #2563eb;
}

    
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav>
        <div class="logo">CineMax</div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#movies">Movies</a></li>
            <li><a href="#booking">Book Seats</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <?php if(isset($_SESSION['user_id'])): ?>
        <!-- User is logged in -->
        <a href="logout.php" class="btn-login">Logout</a>
        <?php else: ?>
        <!-- User is not logged in -->
        <a href="login.php" class="btn-login">Login</a>
        <?php endif; ?>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <h1>Experience Cinema Like Never Before</h1>
        <p>Book your tickets online, choose your favorite seats, and enjoy the best movies in town.</p>
        <a href="#movies" class="cta-btn">Book Now</a>
    </section>

<!-- Movies Section -->
<div class="container" id="movies">
    <h2 class="section-title">Upcoming Shows</h2>

    <div class="movie-grid">

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <div class="movie-card">
                <img 
                    src="/Theater_Project/movie_img/<?php echo $row['poster']; ?>" 
                    alt="<?php echo $row['name']; ?>" 
                    class="movie-poster"
                >

                <div class="movie-info">
                    <h3><?php echo $row['name']; ?></h3>

                    <div class="movie-meta">
                        <span><?php echo $row['genre']; ?></span>
                        <span><?php echo $row['duration']; ?></span>
                    </div>

                    <button class="book-btn"
                        onclick="scrollToBooking('<?php echo $row['name']; ?>')">
                        Book Tickets
                    </button>
                </div>
            </div>

        <?php } ?>

    </div>
</div>

    <!-- Seat Booking Section -->
    <section class="booking-section" id="booking">
        <h2 class="section-title">Select Your Seats</h2>
        <p id="selected-movie">Movie: <span style="color:var(--primary)">The Dark Knight</span></p>

        <div class="screen"></div>

        <ul class="showcase">
            <li><span style="background:var(--seat-avail)"></span> Available</li>
            <li><span style="background:var(--seat-selected)"></span> Selected</li>
            <li><span style="background:var(--seat-occupied)"></span> Occupied</li>
        </ul>

        <div class="seat-container" id="seat-container">
            <!-- Seats will be generated by JS -->
        </div>

        <div class="total-price">
            Total: <span id="total-price">₹0</span>
        </div>
        <button class="cta-btn" style="margin-top:20px;" onclick="alert('Booking Confirmed!')">Confirm Booking</button>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2023 CineMax Theatre Management. All Rights Reserved.</p>
    </footer>

    <!-- JavaScript for Interactivity -->
    <script>
    // 1. Generate Seats Dynamically
    const seatContainer = document.getElementById('seat-container');
    const rows = 6;
    const cols = 8;
    const price = 150; // Price per seat

    // Create Rows and Seats
    for (let i = 0; i < rows; i++) {
        const row = document.createElement('div');
        row.classList.add('row');

        for (let j = 0; j < cols; j++) {
            const seat = document.createElement('div');
            seat.classList.add('seat');

            // Randomly occupy some seats
            if (Math.random() < 0.2) {
                seat.classList.add('occupied');
            }

            seat.addEventListener('click', function() {
                if (!this.classList.contains('occupied')) {
                    this.classList.toggle('selected');
                    updateTotal();
                }
            });

            row.appendChild(seat);
        }
        seatContainer.appendChild(row);
    }

    // 2. Update Total Price
    function updateTotal() {
        const selectedSeats = document.querySelectorAll('.seat.selected');
        const count = selectedSeats.length;
        const total = count * price;
        document.getElementById('total-price').innerText = '₹' + total;
    }

    // 3. Scroll to Booking & Change Movie Name
function scrollToBooking(movieName) {
    // Encode movie name to make it URL-safe
    const movieParam = encodeURIComponent(movieName);

    // Redirect to book_ticket.php with movie name as query string
    window.location.href = `book_ticket.php?movie=${movieParam}`;
}
    </script>
</body>

</html>