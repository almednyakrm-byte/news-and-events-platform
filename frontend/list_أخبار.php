**list_أخبار.php**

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
    <title>أخبار</title>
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
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 mt-4 bg-white rounded-lg shadow-md">
        <header class="flex justify-between items-center py-4">
            <a href="index.php" class="text-lg font-bold text-teal-500">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold text-teal-500"><?= $_SESSION['username'] ?></span>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </header>
        <div class="flex justify-between items-center py-4">
            <h2 class="text-lg font-bold text-teal-500">قائمة الأخبار</h2>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_أخبار.php'">إضافة خبر جديد</button>
        </div>
        <div class="flex justify-between items-center py-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2">عنوان الخبر</th>
                    <th class="px-4 py-2">تاريخ النشر</th>
                    <th class="px-4 py-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be fetched here -->
            </tbody>
        </table>
    </div>

    <script>
        // Search functionality
        function searchRecords() {
            const searchValue = document.getElementById('search').value;
            fetch('../backend/أخبار.php', {
                method: 'GET',
                params: { search: searchValue }
            })
            .then(response => response.json())
            .then(data => {
                const records = document.getElementById('records');
                records.innerHTML = '';
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${record.title}</td>
                        <td class="px-4 py-2">${record.date}</td>
                        <td class="px-4 py-2">
                            <a href="edit_أخبار.php?id=${record.id}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    records.appendChild(row);
                });
            });
        }

        // Delete record functionality
        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا الخبر؟')) {
                fetch('../backend/أخبار.php', {
                    method: 'DELETE',
                    params: { id: id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف الخبر بنجاح');
                        searchRecords();
                    } else {
                        alert('حدث خطأ أثناء حذف الخبر');
                    }
                });
            }
        }

        // Fetch records on page load
        fetch('../backend/أخبار.php')
        .then(response => response.json())
        .then(data => {
            const records = document.getElementById('records');
            data.forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-4 py-2">${record.title}</td>
                    <td class="px-4 py-2">${record.date}</td>
                    <td class="px-4 py-2">
                        <a href="edit_أخبار.php?id=${record.id}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                records.appendChild(row);
            });
        });
    </script>
</body>
</html>

This code uses the Fetch API to fetch records from the backend and display them in a table. It also includes search functionality and delete record functionality using AJAX requests. The code is written in PHP and HTML, with some JavaScript code for the search and delete functionality.