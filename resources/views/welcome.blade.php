<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main x-data="{ count: 0 }" class="flex min-h-screen flex-col items-center justify-center gap-6 px-4 text-center">
        <h1 class="heading-1 heading-gradient max-w-hero">{{ config('app.name') }}</h1>
        <p class="body-3 max-w-hero text-white/70">
            Setup complete. Tailwind, Alpine and the Manrope font are working.
        </p>
        <button @click="count++" class="btn-primary">
            Clicked <span x-text="count"></span> times
        </button>
    </main>
</body>
</html>