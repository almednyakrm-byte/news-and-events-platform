**list_تصويت.php**

<?php
// Session validation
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
    <title>تصويت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .bg-emerald-600 {
            background-color: #0d6efd;
        }
        .text-teal-500 {
            color: #0fc2c9;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <header class="bg-emerald-600 p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
                <div class="flex items-center">
                    <span class="text-teal-500 mr-2">مرحباً <?= $_SESSION['username'] ?></span>
                    <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
                </div>
            </nav>
        </header>
        <main class="bg-white p-4 rounded shadow-md">
            <h2 class="text-lg font-bold mb-4">قائمة التصويت</h2>
            <div class="flex justify-between mb-4">
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_تصويت.php'">إضافة جديد</button>
                <input type="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="بحث" id="search" oninput="filterList()">
            </div>
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr>
                        <th class="border border-gray-400 p-2">الاسم</th>
                        <th class="border border-gray-400 p-2">الإجراء</th>
                    </tr>
                </thead>
                <tbody id="list">
                    <?php
                    // Fetch list records from backend
                    $url = '../backend/تصويت.php';
                    $response = fetch($url);
                    $data = json_decode($response, true);
                    foreach ($data as $item) {
                        ?>
                        <tr>
                            <td class="border border-gray-400 p-2"><?= $item['name'] ?></td>
                            <td class="border border-gray-400 p-2">
                                <a href="edit_تصويت.php?id=<?= $item['id'] ?>" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mr-2">تعديل</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteItem(<?= $item['id'] ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        function filterList() {
            const search = document.getElementById('search').value.toLowerCase();
            const list = document.getElementById('list');
            const rows = list.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    if (cell.textContent.toLowerCase().includes(search)) {
                        match = true;
                        break;
                    }
                }
                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        function deleteItem(id) {
            if (confirm('هل أنت متأكد من حذف هذا العنصر؟')) {
                fetch('../backend/تصويت.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('تم حذف العنصر بنجاح');
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف العنصر');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }

        function fetch(url) {
            return fetch(url)
            .then(response => response.json())
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>

This code includes a premium Tailwind UI design, session validation, and a list of records with actions. The search bar filters elements in real-time, and the AJAX JavaScript code fetches list records from the backend and handles DELETE requests.