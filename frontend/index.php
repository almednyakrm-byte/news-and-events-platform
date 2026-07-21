<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة أخبار وفعاليات مع نظام تعليقات وتصويت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة أخبار وفعاليات مع نظام تعليقات وتصويت</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً بكم</h2>
            <p>منصة أخبار وفعاليات مع نظام تعليقات وتصويت</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">أخبار</h3>
                    <p id="news-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">فعاليات</h3>
                    <p id="events-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">تعليقات</h3>
                    <p id="comments-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">تصويت</h3>
                    <p id="votes-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none p-0 mb-0">
                <li class="mb-2">
                    <a href="news.php" class="text-lg font-bold text-emerald-600 hover:text-teal-500">أخبار</a>
                </li>
                <li class="mb-2">
                    <a href="events.php" class="text-lg font-bold text-emerald-600 hover:text-teal-500">فعاليات</a>
                </li>
                <li class="mb-2">
                    <a href="comments.php" class="text-lg font-bold text-emerald-600 hover:text-teal-500">تعليقات</a>
                </li>
                <li class="mb-2">
                    <a href="votes.php" class="text-lg font-bold text-emerald-600 hover:text-teal-500">تصويت</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('news-count').innerText = data.news_count;
                document.getElementById('events-count').innerText = data.events_count;
                document.getElementById('comments-count').innerText = data.comments_count;
                document.getElementById('votes-count').innerText = data.votes_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a Javascript API call from the backend files.

Please note that you need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, you need to create the backend files that handle the API requests and return the stats data.

You also need to create the backend files that handle the API requests and return the stats data. For example, you can create a file called `api.php` that handles the API request and returns the stats data:


<?php
// api.php

// Check if the API request is for stats
if (isset($_GET['stats'])) {
    // Fetch stats from the database
    $news_count = 10; // Replace with actual database query
    $events_count = 20; // Replace with actual database query
    $comments_count = 30; // Replace with actual database query
    $votes_count = 40; // Replace with actual database query

    // Return the stats data as JSON
    header('Content-Type: application/json');
    echo json_encode([
        'news_count' => $news_count,
        'events_count' => $events_count,
        'comments_count' => $comments_count,
        'votes_count' => $votes_count,
    ]);
    exit;
}
?>


This is just an example and you need to replace the database queries with actual queries that fetch the stats data from your database.