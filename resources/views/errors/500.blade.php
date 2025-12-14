<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error | Food Pantry Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 text-center">
            <!-- Icon -->
            <div class="flex justify-center mb-6">
                <div class="bg-red-100 rounded-full p-6">
                    <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Error Code -->
            <h1 class="text-6xl md:text-7xl font-bold text-slate-800 mb-4">500</h1>

            <!-- Error Message -->
            <h2 class="text-2xl md:text-3xl font-semibold text-slate-700 mb-4">
                Internal Server Error
            </h2>

            <p class="text-slate-600 text-lg mb-2">
                Something went wrong on our end.
            </p>
            
            <p class="text-slate-500 mb-8">
                {{ $message ?? 'We\'re working to fix the problem. Please try again later.' }}
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button
                    onclick="location.reload()"
                    class="flex items-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium rounded-lg transition-colors duration-200 w-full sm:w-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Retry
                </button>
                
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 w-full sm:w-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Go to Dashboard
                </a>
            </div>

            <!-- Additional Info -->
            <div class="mt-8 pt-8 border-t border-slate-200">
                <p class="text-sm text-slate-500">
                    If this problem persists, please contact the administrator at 
                    <a href="mailto:admin@foodtrack.com" class="text-blue-600 hover:underline">
                        admin@foodtrack.com
                    </a>
                </p>
                @if(config('app.debug'))
                    <p class="text-xs text-red-500 mt-2">
                        Debug mode is enabled. Check logs for detailed error information.
                    </p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>