<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel React App</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    @viteReactRefresh
    @vite('resources/js/app.jsx')
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-6">
        <!-- Laravel Form -->
        <h2 class="text-xl font-semibold mb-4">Add New Person</h2>
        <form action="/people" method="POST" class="mb-8 space-y-4">
            @csrf
            <input type="text" name="first_name" placeholder="First Name" class="border p-2 w-full rounded" required>
            <input type="text" name="last_name" placeholder="Last Name" class="border p-2 w-full rounded" required>
            <button type="submit" class="bg-blue-500 text-white p-2 w-full rounded hover:bg-blue-600">Submit</button>
        </form>

        <!-- React Table -->
        <div id="root"></div>
    </div>
</body>
</html>