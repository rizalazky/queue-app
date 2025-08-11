<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col items-center justify-center">

    <h1 class="text-4xl font-bold mb-8">Welcome to Queue System</h1>

    <div class="bg-gray-800 p-8 rounded-lg shadow-lg">
        <h2 class="text-xl font-semibold mb-4">Available Pages</h2>
        <ul class="space-y-4">
            <li>
                <a href="{{ route('take-queue') }}" 
                   class="block bg-blue-500 hover:bg-blue-600 text-white py-3 px-6 rounded-lg text-center">
                    🎫 Take Queue
                </a>
            </li>
            <li>
                <a href="{{ route('queue-display') }}" 
                   class="block bg-green-500 hover:bg-green-600 text-white py-3 px-6 rounded-lg text-center">
                    📺 Queue Display
                </a>
            </li>
        </ul>
    </div>

</body>
</html>
