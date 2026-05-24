<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $toolName }} Passphrase Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-{{ $themeColor }}-600 p-6 text-center">
            <h2 class="text-2xl font-bold text-white">{{ $toolName }} Access</h2>
            <p class="text-{{ $themeColor }}-100 mt-1 text-sm">Passphrase Authentication</p>
        </div>

        <div class="p-8">
            <form method="GET" class="space-y-6">
                <div>
                    <label for="passphrase" class="block text-sm font-medium text-gray-700 mb-1">Enter Passphrase</label>
                    <input type="text" id="passphrase" name="passphrase" required autofocus
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-{{ $themeColor }}-500 focus:border-{{ $themeColor }}-500 transition-colors outline-none"
                        placeholder="••••••••••••••••">
                </div>

                <button type="submit"
                    class="w-full bg-{{ $themeColor }}-600 hover:bg-{{ $themeColor }}-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    Verify Passphrase
                </button>
            </form>

            <div class="mt-8 bg-{{ $themeColor }}-50 border border-{{ $themeColor }}-100 rounded-lg p-4">
                <h3 class="text-sm font-semibold text-{{ $themeColor }}-800 mb-2 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Access Instructions
                </h3>
                <ol class="list-decimal list-inside text-xs text-{{ $themeColor }}-700 space-y-1.5 ml-1">
                    <li>Check your admin email for the current passphrase</li>
                    <li>Enter the passphrase to proceed to login</li>
                    <li>Complete password authentication</li>
                </ol>
            </div>
        </div>

        <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-500">Access URL: <span class="font-mono bg-gray-200 px-1.5 py-0.5 rounded">/{{ $toolPath }}</span></p>
        </div>
    </div>
</body>
</html>
