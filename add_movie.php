<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Movie - Theater Style</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0a0f1c, #111827, #1e3a8a);
    min-height: 100vh;
    padding: 20px;
}

/* Container */
.container {
    max-width: 550px;
    margin: auto;
    background: rgba(17, 24, 39, 0.95);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.7);
    border: 1px solid rgba(59, 130, 246, 0.3);
}

/* Header */
.header {
    text-align: center;
    margin-bottom: 30px;
}

.logo {
    font-size: 2rem;
    font-weight: bold;
    background: linear-gradient(90deg, #3b82f6, #ffffff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.header h2 {
    color: #ffffff;
    margin-top: 10px;
}

.header p {
    color: #9ca3af;
}

/* Form */
.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: flex;
    gap: 85px;
    margin-bottom: 20px;
}

/* Labels */
label {
    color: #e5e7eb;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    font-size: 14px;
}

/* Inputs */
input {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #374151;
    background: #0f172a;
    color: #fff;
    transition: 0.3s;
}

input::placeholder {
    color: #6b7280;
}

input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 10px rgba(59,130,246,0.5);
    outline: none;
}

/* Button */
.btn {
    width: 100%;
    padding: 16px;
    background: linear-gradient(90deg, #2563eb, #3b82f6);
    border: none;
    color: white;
    font-weight: 600;
    font-size: 16px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn:hover {
    background: linear-gradient(90deg, #1d4ed8, #2563eb);
    transform: translateY(-2px);
}

.btn:active {
    transform: scale(0.98);
}

/* Alerts */
.success {
    background: rgba(34,197,94,0.2);
    color: #22c55e;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.error {
    background: rgba(239,68,68,0.2);
    color: #ef4444;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

/* Mobile Responsive */
@media (max-width: 600px) {
    .form-row {
        flex-direction: column;
        gap: 15px;
    }

    .container {
        padding: 25px;
    }
}
</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🎬 MOVIE</div>
            <h2>Add New Movie</h2>
            <p>Complete the details to add premium content to your theater</p>
        </div>

        <?php
        if(isset($success)) echo "<div class='success'>✅ Movie added successfully to theater collection!</div>";
        if(isset($error)) echo "<div class='error'>❌ Please fix the errors above</div>";
        ?>

        <form action="movie_insert.php" method="post" id="movieForm" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Movie Title</label>
                    <input type="text" id="name" name="name" placeholder="Enter blockbuster movie name" required>
                </div>
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <input type="text" id="genre" name="genre" placeholder="Action, Thriller, Romance..." required>
                </div>
            </div>

            <div class="form-group">
                <label for="duration">Duration</label>
                <input type="text" id="duration" name="duration" placeholder="2h 45m" required>
            </div>

            <div class="form-group">
                <label for="poster_url">Poster Image URL</label>
                <input type="file" id="poster_url" name="movie_img"  required>
            </div>

            <button type="submit" name="add_movie" class="btn" id="submitBtn">
                🎥 Add Movie to Theater
            </button>
        </form>
    </div>

    <script>
        // Enhanced form interactions
        document.getElementById('movieForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            btn.classList.add('loading');
            btn.innerHTML = '';
        });

        // Smart duration formatting
        document.getElementById('duration').addEventListener('input', function(e) {
            let value = e.target.value
                .replace(/[^0-9hHmM\s]/g, '')
                .replace(/\s+/g, ' ')
                .trim();
            
            // Auto-add space if needed
            if (/\d$/.test(value) && !/[hHmM]/.test(value.slice(-1))) {
                value += ' ';
            }
            e.target.value = value;
        });

        // Input glow effect on focus
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>

