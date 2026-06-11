<?php
include("../conn.php"); // Database connection

$query = "SELECT * FROM movies";
$result = mysqli_query($conn, $query);

$num = mysqli_num_rows($result);

$booking = "SELECT * FROM `bookings`";
$show = mysqli_query($conn, $booking);

// Fetch data
$sql = "SELECT * FROM showtimes";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="hi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theater Admin Panel - Cinema Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #f8f9fa;
    /* overflow: hidden; */
}

/* Sidebar */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
    color: white;
    z-index: 1000;
    transition: all 0.3s ease;
}

.sidebar.collapsed {
    width: 70px;
}

.logo {
    display: flex;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    font-size: 20px;
    font-weight: 600;
}

.logo i {
    font-size: 28px;
    margin-right: 12px;
}

.nav-list {
    list-style: none;
    padding: 20px 0;
}

.nav-item {
    margin-bottom: 5px;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 15px 25px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
}

.nav-link:hover,
.nav-link.active {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-right: 4px solid #3b82f6;
}

.nav-link i {
    font-size: 18px;
    width: 25px;
    margin-right: 15px;
}

.nav-link span {
    font-weight: 500;
}

/* Main Content */
.main-content {
    margin-left: 260px;
    min-height: 100vh;
    transition: all 0.3s ease;
    height: 100vh;
    overflow-y: auto;
}

.main-content.expanded {
    margin-left: 70px;
}

/* Top Navbar */
.top-navbar {
    background: white;
    padding: 20px 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.sidebar-toggle {
    background: none;
    border: none;
    font-size: 20px;
    color: #6b7280;
    margin-right: 20px;
    cursor: pointer;
}

#page-title {
    font-size: 24px;
    font-weight: 600;
    color: #1f2937;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.notification {
    position: relative;
    cursor: pointer;
}

.badge {
    position: absolute;
    top: -5px;
    right: -5px;
    font-size: 10px;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 8px 15px;
    border-radius: 25px;
    background: #f3f4f6;
    transition: all 0.3s ease;
}

.user-profile:hover {
    background: #e5e7eb;
}

.user-profile img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

/* Content */
.content {
    padding: 30px;
    height: calc(100vh - 120px);
    overflow-y: auto;
}

.content-section {
    display: none;
}

.content-section.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Stat Cards */
:root {
    --primary: #3b82f6;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
}

.stat-card {
    background: linear-gradient(135deg, var(--bg-color) 0%, var(--bg-color) 100%);
    color: white;
    padding: 25px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 120px;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.stat-card.bg-primary {
    --bg-color: var(--primary);
}

.stat-card.bg-success {
    --bg-color: var(--success);
}

.stat-card.bg-warning {
    --bg-color: var(--warning);
}

.stat-card.bg-danger {
    --bg-color: var(--danger);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-right: 20px;
}

.stat-info h3 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.stat-info p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

/* Cards */
.card {
    background: white;
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    margin-bottom: 25px;
}

.card-header {
    padding: 20px 25px;
    border-bottom: 1px solid #e5e7eb;
    background: #f8fafc;
    border-radius: 15px 15px 0 0 !important;
}

.card-body {
    padding: 25px;
}

/* Occupancy */
.occupancy-item {
    margin-bottom: 20px;
}

.occupancy-bar {
    height: 8px;
    background: #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 5px;
}

.occupancy-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 0.3s ease;
}

.occupancy-info {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #6b7280;
}

/* Buttons */
.btn {
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 500;
}

/* Table */
.table th {
    border-top: none;
    font-weight: 600;
    color: #374151;
}

.img-thumbnail {
    width: 60px;
    height: 80px;
    object-fit: cover;
}
</style>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-theater-masks"></i>
                <span>TheaterPro</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="#dashboard" class="nav-link active" data-section="dashboard">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#movies" class="nav-link" data-section="movies">
                        <i class="fas fa-film"></i>
                        <span>Movies</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#shows" class="nav-link" data-section="shows">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Shows</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#bookings" class="nav-link" data-section="bookings">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Bookings</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#screens" class="nav-link" data-section="screens">
                        <i class="fas fa-tv"></i>
                        <span>Screens</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#reports" class="nav-link" data-section="reports">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#settings" class="nav-link" data-section="settings">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="navbar-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 id="page-title">Dashboard</h1>
            </div>
            <div class="navbar-right">
                <div class="notification">
                    <i class="fas fa-bell"></i>
                    <span class="badge bg-danger">3</span>
                </div>
                <div class="user-profile">
                    <img src="https://via.placeholder.com/40" alt="Admin">
                    <span>Admin User</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </header>

        <!-- Content Sections -->
        <main class="content">
            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section active">
                <div class="row">
                    <!-- Stats Cards -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card bg-primary">
                            <div class="stat-icon">
                                <i class="fas fa-film"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $num; ?></h3>
                                <p>Total Movies</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card bg-success">
                            <div class="stat-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div class="stat-info">
                                <h3>128</h3>
                                <p>Today's Shows</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card bg-warning">
                            <div class="stat-icon">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <div class="stat-info">
                                <h3>892</h3>
                                <p>Total Bookings</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card bg-danger">
                            <div class="stat-icon">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                            <div class="stat-info">
                                <h3>₹2.45L</h3>
                                <p>Today's Revenue</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Recent Bookings</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Customer</th>
                                                <th>Movie</th>
                                                <th>Show</th>
                                                <th>Seats</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Rahul Sharma</td>
                                                <td>Avengers</td>
                                                <td>Screen 1 - 6:00 PM</td>
                                                <td>4</td>
                                                <td>₹800</td>
                                                <td><span class="badge bg-success">Confirmed</span></td>
                                            </tr>
                                            <tr>
                                                <td>Priya Singh</td>
                                                <td>Jawan</td>
                                                <td>Screen 2 - 9:00 PM</td>
                                                <td>2</td>
                                                <td>₹400</td>
                                                <td><span class="badge bg-warning">Pending</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Screen Occupancy</h5>
                            </div>
                            <div class="card-body">
                                <div class="occupancy-item">
                                    <div class="occupancy-bar">
                                        <div class="occupancy-fill bg-success" style="width: 75%"></div>
                                    </div>
                                    <div class="occupancy-info">
                                        <span>Screen 1</span>
                                        <span>75%</span>
                                    </div>
                                </div>
                                <div class="occupancy-item">
                                    <div class="occupancy-bar">
                                        <div class="occupancy-fill bg-warning" style="width: 60%"></div>
                                    </div>
                                    <div class="occupancy-info">
                                        <span>Screen 2</span>
                                        <span>60%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Movies Section -->
            <section id="movies" class="content-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="fas fa-film text-primary"></i> Movies Management</h3>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMovieModal">
                        <i class="fas fa-plus"></i> Add Movie
                    </button>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Movies List</h5>
                                <input type="text" class="form-control" style="width: 250px;"
                                    placeholder="Search movies...">
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Poster</th>
                                                <th>Title</th>
                                                <th>Duration</th>
                                                <th>Language</th>
                                                <th>Genre</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                                            <tr>
                                                <td><img src="/Theater_Project/movie_img/<?php echo $row['poster']; ?>"
                                                        class="img-thumbnail" alt="Poster"></td>
                                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['duration']); ?></td>
                                                <td><?php echo htmlspecialchars($row['language']); ?></td>
                                                <td><?php echo htmlspecialchars($row['genre']); ?></td>
                                                <td><span
                                                        class="badge bg-success"><?php echo htmlspecialchars($row['status']); ?></span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-warning me-1 edit-movie-btn"
                                                        data-bs-toggle="modal" data-bs-target="#editMovieModal"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                        data-duration="<?php echo htmlspecialchars($row['duration']); ?>"
                                                        data-language="<?php echo htmlspecialchars($row['language']); ?>"
                                                        data-genre="<?php echo htmlspecialchars($row['genre']); ?>"
                                                        data-status="<?php echo htmlspecialchars($row['status']); ?>"
                                                        data-poster="<?php echo htmlspecialchars($row['poster']); ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Shows Section -->
            <section id="shows" class="content-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="fas fa-calendar-alt text-success"></i> Show Schedule</h3>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addShowModal">
                        <i class="fas fa-plus"></i> Add Show
                    </button>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Today's Shows</h5>
                                <input type="date" class="form-control" style="width: 200px;">
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Movie</th>
                                                <th>Time</th>
                                                <th>Price</th>
                                                <th>Actions</th>
                                            </tr>
0                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Avengers</td>
                                                <td>Screen 1</td>
                                                <td>15 Dec</td>
                                                <td>6:00 PM</td>
                                                <td>₹200</td>
                                                <td>120/150</td>
                                                <td><span class="badge bg-info">Running</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary"><i
                                                            class="fas fa-eye"></i></button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Jawan</td>
                                                <td>Screen 2</td>
                                                <td>15 Dec</td>
                                                <td>9:00 PM</td>
                                                <td>₹250</td>
                                                <td>80/150</td>
                                                <td><span class="badge bg-warning">Upcoming</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary"><i
                                                            class="fas fa-eye"></i></button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Bookings Section -->
            <section id="bookings" class="content-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="fas fa-ticket-alt text-warning"></i> Bookings Management</h3>
                    <button class="btn btn-warning">
                        <i class="fas fa-file-export"></i> Export
                    </button>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>All Bookings</h5>
                                <div class="d-flex gap-2">
                                    <select class="form-select" style="width: auto;">
                                        <option>All Status</option>
                                        <option>Confirmed</option>
                                        <option>Pending</option>
                                        <option>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">

                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Booking ID</th>
                                                <th>Customer</th>
                                                <th>Movie</th>
                                                <th>Show</th>
                                                <th>Seats</th>
                                                <th>Amount</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                        while($data = mysqli_fetch_assoc($show)){
                                        ?>
                                            <tr>
                                                <td><?php echo $data["id"] ?></td>
                                                <td><?php echo $data["user_name"] ?></td>
                                                <td><?php echo $data["movie_name"] ?></td>
                                                <td><?php echo $data["time"] ?></td>
                                                <td>A12,A13</td>
                                                <td><?php echo $data["total_price"] ?></td>
                                                <td><?php echo $data["date"] ?></td>
                                                <td><span class="badge bg-success">Confirmed</span></td>
                                            </tr>
                                            <?php 
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Screens Section -->
            <section id="screens" class="content-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="fas fa-tv text-info"></i> Screens Management</h3>
                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addScreenModal">
                        <i class="fas fa-plus"></i> Add Screen
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-tv fa-3x text-info mb-3"></i>
                                <h5>Screen 1</h5>
                                <p class="text-muted">150 Seats</p>
                                <span class="badge bg-success">Active</span>
                                <div class="mt-3">
                                    <button class="btn btn-sm btn-outline-info me-1"><i
                                            class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-tv fa-3x text-info mb-3"></i>
                                <h5>Screen 2</h5>
                                <p class="text-muted">120 Seats</p>
                                <span class="badge bg-success">Active</span>
                                <div class="mt-3">
                                    <button class="btn btn-sm btn-outline-info me-1"><i
                                            class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Reports Section -->
            <section id="reports" class="content-section">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3><i class="fas fa-chart-bar text-danger"></i> Reports & Analytics</h3>
                    </div>
                    <div class="col-md-6 text-end">
                        <select class="form-select d-inline-block w-auto">
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                            <option>This Month</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Revenue Chart</h5>
                            </div>
                            <div class="card-body">
                                <div
                                    style="height: 300px; background: #f8f9fa; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #6b7280;">
                                    Revenue Chart will be here (Chart.js)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Quick Stats</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6 border-end">
                                        <h4>₹2.45L</h4>
                                        <p>Today Revenue</p>
                                    </div>
                                    <div class="col-6">
                                        <h4>892</h4>
                                        <p>Total Tickets</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings" class="content-section">
                <div class="row">
                    <div class="col-lg-8">
                        <h3><i class="fas fa-cog text-secondary"></i> Settings</h3>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Theater Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <form>
                                            <div class="mb-3">
                                                <label class="form-label">Theater Name</label>
                                                <input type="text" class="form-control" value="PVR Cinemas">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Location</label>
                                                <input type="text" class="form-control" value="Mumbai">
                                            </div>
                                            <button class="btn btn-primary">Save</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Ticket Pricing</h6>
                                    </div>
                                    <div class="card-body">
                                        <form>
                                            <div class="mb-3">
                                                <label class="form-label">Regular (₹)</label>
                                                <input type="number" class="form-control" value="200">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Premium (₹)</label>
                                                <input type="number" class="form-control" value="300">
                                            </div>
                                            <button class="btn btn-primary">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card sticky-top" style="top: 20px;">
                            <div class="card-header">
                                <h6>Quick Actions</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-primary">Backup Data</button>
                                    <button class="btn btn-outline-success">Clear Cache</button>
                                    <button class="btn btn-outline-warning">Activity Log</button>
                                    <button class="btn btn-outline-danger">Logout</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Add Movie Modal -->
    <div class="modal fade" id="addMovieModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Movie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="movie_insert.php" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Poster</label>
                                <input type="file" name="movie_img" class="form-control" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Title</label>
                                <input type="text" name="name" class="form-control" placeholder="Movie Title" required>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Duration</label>
                                <input type="text" name="duration" class="form-control" placeholder="120 min" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Language</label>
                                <select name="language" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="Hindi">Hindi</option>
                                    <option value="English">English</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Genre *</label>
                                <select name="genre" class="form-select" required>
                                    <option value="">Select Genre</option>
                                    <option value="Action">Action</option>
                                    <option value="Drama">Drama</option>
                                    <option value="Comedy">Comedy</option>
                                    <option value="Thriller">Thriller</option>
                                    <option value="Romance">Romance</option>
                                    <option value="Horror">Horror</option>
                                    <option value="Sci-Fi">Sci-Fi</option>
                                    <option value="Animation">Animation</option>
                                    <option value="Adventure">Adventure</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status *</label>
                                <select name="status" class="form-select" required>
                                    <option value="">Select Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="Upcoming">Upcoming</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" name="add_movie" class="btn btn-primary">Add Movie</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Movie Modal -->
    <div class="modal fade" id="editMovieModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Movie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="movie_update.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="movie_id" id="edit_movie_id">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Current Poster</label>
                                <img id="edit_current_poster" src="" class="img-thumbnail mb-2"
                                    style="width: 100%; height: 150px; object-fit: cover;">
                                <input type="file" name="movie_img" class="form-control">
                                <small class="text-muted">Leave empty to keep current poster</small>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Title *</label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Duration *</label>
                                <input type="text" name="duration" id="edit_duration" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Language *</label>
                                <select name="language" id="edit_language" class="form-control" required>
                                    <option value="Hindi">Hindi</option>
                                    <option value="English">English</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Genre *</label>
                                <select name="genre" id="edit_genre" class="form-select" required>
                                    <option value="Action">Action</option>
                                    <option value="Drama">Drama</option>
                                    <option value="Comedy">Comedy</option>
                                    <option value="Thriller">Thriller</option>
                                    <option value="Romance">Romance</option>
                                    <option value="Horror">Horror</option>
                                    <option value="Sci-Fi">Sci-Fi</option>
                                    <option value="Animation">Animation</option>
                                    <option value="Adventure">Adventure</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status *</label>
                                <select name="status" id="edit_status" class="form-select" required>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="Upcoming">Upcoming</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" name="update_movie" class="btn btn-warning">Update Movie</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Show Modal -->
    <div class="modal fade" id="addShowModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Show</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Movie</label>
                            <input type="text" name="movie" class="form-control">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Time</label>
                                <input type="time" name="time" class="form-control">
                            </div>
                        </div>
                        <button type="submit" name="submit" class="btn btn-success mt-3">Add Show</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php
$message = "";

if (isset($_POST['submit'])) {
    $movie = $_POST['movie'];
    $time = $_POST['time'];

    $query = "INSERT INTO showtimes (movie_name, time) VALUES ('$movie', '$time')";
    
    if (mysqli_query($conn, $query)) {
        $message = "Show inserted...";
    } else {
        $message = "Error inserting data";
    }
}

?>


    <!-- Add Screen Modal -->
    <div class="modal fade" id="addScreenModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Screen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Screen Name</label>
                            <input type="text" class="form-control" placeholder="Screen 3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Total Seats</label>
                            <input type="number" class="form-control" placeholder="150">
                        </div>
                        <button type="submit" class="btn btn-info">Add Screen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Navigation functionality
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');
        const contentSections = document.querySelectorAll('.content-section');
        const pageTitle = document.getElementById('page-title');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const sidebarToggle = document.getElementById('sidebarToggle');

        // Section switching
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const sectionId = this.getAttribute('data-section');

                // Update active nav link
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                // Update page title
                const titles = {
                    'dashboard': 'Dashboard',
                    'movies': 'Movies Management',
                    'shows': 'Show Schedule',
                    'bookings': 'Bookings Management',
                    'screens': 'Screens Management',
                    'reports': 'Reports & Analytics',
                    'settings': 'Settings'
                };
                pageTitle.textContent = titles[sectionId] || 'Dashboard';

                // Show active section
                contentSections.forEach(section => {
                    section.classList.remove('active');
                });
                document.getElementById(sectionId).classList.add('active');
            });
        });

        // Sidebar toggle
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');

            const icon = this.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.replace('fa-bars', 'fa-bars-staggered');
            } else {
                icon.classList.replace('fa-bars-staggered', 'fa-bars');
            }
        });

        // Edit Movie Modal functionality
        const editMovieModal = document.getElementById('editMovieModal');
        const editMovieButtons = document.querySelectorAll('.edit-movie-btn');

        editMovieButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const duration = this.getAttribute('data-duration');
                const language = this.getAttribute('data-language');
                const genre = this.getAttribute('data-genre');
                const status = this.getAttribute('data-status');
                const poster = this.getAttribute('data-poster');

                // Populate form fields
                document.getElementById('edit_movie_id').value = id;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_duration').value = duration;
                document.getElementById('edit_language').value = language;
                document.getElementById('edit_genre').value = genre;
                document.getElementById('edit_status').value = status;
                document.getElementById('edit_current_poster').src =
                    '/Theater_Project/movie_img/' + poster;

                // Show modal
                const modal = new bootstrap.Modal(editMovieModal);
                modal.show();
            });
        });

        // Delete movie functionality (demo)
        document.querySelectorAll('.delete-movie-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this movie?')) {
                    const movieId = this.getAttribute('data-id');
                    alert('Movie ID ' + movieId + ' deleted! (Demo)');
                }
            });
        });

        // Notification dropdown (demo)
        document.querySelector('.notification').addEventListener('click', function() {
            alert('Notifications will open here!');
        });

        // User profile dropdown (demo)
        document.querySelector('.user-profile').addEventListener('click', function() {
            alert('User menu will open here!');
        });
    });
    </script>
</body>

</html>