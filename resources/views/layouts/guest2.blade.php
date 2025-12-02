<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/kazibufast.png') }}" type="image/png">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}" />

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-light" style="height: 100vh; margin: 0;">

    <!-- Fullscreen container -->
    <div class="d-flex flex-column justify-content-center align-items-center text-center"
         style="height: 100%; width: 100%;">

        <h3 class="mb-4">Click below to turn off James Mante’s Internet</h3>

        <!-- Centered Bootstrap Button -->
        <button id="turnOffBtn" type="button" class="btn btn-danger btn-lg">
            Turn Off Internet
        </button>

        <!-- Hidden message placeholder -->
        <div id="message" class="mt-4 fw-bold text-success" style="display: none;"></div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const button = document.getElementById('turnOffBtn');
            const message = document.getElementById('message');

            button.addEventListener('click', () => {
                // Change button to loading state
                button.disabled = true;
                button.innerHTML = `
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    Turning off Internet...
                `;

                // Simulate a delay (e.g., API call)
                setTimeout(() => {
                    button.style.display = 'none';
                    message.style.display = 'block';
                    message.innerHTML = `
                        James Mante’s Internet has been turned off.<br>
                        <span class="text-danger">He will be in rage now 😈</span>
                    `;
                }, 3000); // 3 seconds delay
            });
        });
    </script>
</body>
</html>
