**create_أخبار.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $author = trim($_POST['author']);

    if (!empty($title) && !empty($content) && !empty($author)) {
        // Insert data into database
        $sql = "INSERT INTO news (title, content, author) VALUES ('$title', '$content', '$author')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Redirect back to list page
            header('Location: list_أخبار.php');
            exit;
        } else {
            echo 'Error inserting data';
        }
    } else {
        echo 'Please fill in all fields';
    }
}

// Include header
require_once '../includes/header.php';

// Include Tailwind CSS
?>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<!-- Create news form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create News</h2>
    <form id="create-news-form" method="post">
        <div class="mb-4">
            <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Title</label>
            <input type="text" id="title" name="title" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="content" class="block text-sm font-bold text-gray-700 mb-2">Content</label>
            <textarea id="content" name="content" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
        </div>
        <div class="mb-4">
            <label for="author" class="block text-sm font-bold text-gray-700 mb-2">Author</label>
            <input type="text" id="author" name="author" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <button type="submit" name="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">Create News</button>
    </form>
</div>

<!-- Include JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#create-news-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/أخبار.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_أخبار.php';
                    } else {
                        alert('Error creating news');
                    }
                }
            });
        });
    });
</script>

<!-- Include footer -->
<?php
require_once '../includes/footer.php';
?>


**backend/أخبار.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form data has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $author = trim($_POST['author']);

    if (!empty($title) && !empty($content) && !empty($author)) {
        // Insert data into database
        $sql = "INSERT INTO news (title, content, author) VALUES ('$title', '$content', '$author')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo 'success';
        } else {
            echo 'Error inserting data';
        }
    } else {
        echo 'Please fill in all fields';
    }
}
?>