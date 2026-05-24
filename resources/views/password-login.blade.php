<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $toolName }} Password Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-{{ $themeColor }}-600 p-6 text-center">
            <h2 class="text-2xl font-bold text-white">{{ $toolName }} Login</h2>
            <p class="text-{{ $themeColor }}-100 mt-1 text-sm">Secure Admin Access</p>
        </div>

        <div class="p-8">
            @if(isset($error))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">{{ $error }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="/{{ $toolPath }}/password" class="space-y-6">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password for <span class="font-semibold text-{{ $themeColor }}-600">{{ $admin->email ?? 'admin' }}</span>
                    </label>
                    <input type="password" id="password" name="password" required autofocus
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-{{ $themeColor }}-500 focus:border-{{ $themeColor }}-500 transition-colors outline-none"
                        placeholder="••••••••••••••••">
                </div>

                <button type="submit"
                    class="w-full bg-{{ $themeColor }}-600 hover:bg-{{ $themeColor }}-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex justify-center items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Authenticate
                </button>
            </form>
        </div>

        <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-500">Access URL: <span class="font-mono bg-gray-200 px-1.5 py-0.5 rounded">/{{ $toolPath }}/password</span></p>
        </div>
    </div>
</body>
</html>
