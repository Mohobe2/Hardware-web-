<?php
// Simulate login status
$loggedIn = false; // Change to true if user is logged in
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            display: flex;
            gap: 20px;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 250px;
        }

        .card h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 1em;
            margin-bottom: 20px;
        }

        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 1em;
        }

        button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Free Exam Card -->
        <div class="card">
            <h2>Free Exam</h2>
            <p>Access this exam for free!</p>
            <button onclick="alert('You are taking the free exam!')">Take Exam</button>
        </div>

        <!-- Paid Exam Card -->
        <div class="card">
            <h2>Paid Exam</h2>
            <p>This exam is only available for logged-in users.</p>
            <?php if ($loggedIn): ?>
                <button onclick="alert('You are taking the paid exam!')">Take Exam</button>
            <?php else: ?>
                <button disabled>You must log in to access</button>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?