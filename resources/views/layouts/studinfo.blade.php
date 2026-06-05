<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Information</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .page-section {
            margin-bottom: 16px;
        }

        img {
            display: block;
        }
    </style>
</head>
<body>
    <main>
        @yield('content')
    </main>
</body>
</html>