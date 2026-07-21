**create_تصويت.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';

// Form data validation and processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Validate form data
    if (empty($name) || empty($description) || empty($start_date) || empty($end_date)) {
        $errors = array('name' => 'Name is required', 'description' => 'Description is required', 'start_date' => 'Start date is required', 'end_date' => 'End date is required');
    } else {
        // Insert new record
        $sql = "INSERT INTO votes (name, description, start_date, end_date) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $description, $start_date, $end_date]);

        // Redirect back to list page
        header('Location: list_تصويت.php');
        exit;
    }
}

// Form fields
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New Vote</h2>
    <form id="create-vote-form" class="space-y-6" method="post">
        <div class="space-y-2">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="space-y-2">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
        </div>
        <div class="space-y-2">
            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="space-y-2">
            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" id="end_date" name="end_date" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-teal-500 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">Create Vote</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-vote-form').submit(function(event) {
            event.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/تصويت.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_تصويت.php';
                    } else {
                        alert('Error creating vote');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**backend/تصويت.php**

<?php
// Process form data
$name = $_POST['name'];
$description = $_POST['description'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];

// Validate form data
if (empty($name) || empty($description) || empty($start_date) || empty($end_date)) {
    echo 'error';
} else {
    // Insert new record
    $sql = "INSERT INTO votes (name, description, start_date, end_date) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $description, $start_date, $end_date]);

    // Return success response
    echo 'success';
}
?>

Note: This code assumes you have a `header.php`, `navigation.php`, and `footer.php` files that include the necessary HTML for the page header, navigation, and footer. It also assumes you have a `pdo` object set up for database interactions. Additionally, this code uses the jQuery library for the AJAX request. Make sure to include the jQuery library in your HTML file.