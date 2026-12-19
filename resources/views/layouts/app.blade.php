
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') · Training Institute</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">

    <div class="flex min-h-screen flex-col">

        @include('partials.navbar')

        <div class="flex flex-1 flex-col">

            <header class="border-b border-gray-200 bg-white px-4 py-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    <div class="text-sm text-gray-500">
                        <span>Training Institute</span>
                        <span class="mx-2">/</span>
                        <span>@yield('section', 'Overview')</span>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">
                            @yield('heading', 'Overview')
                        </h1>

                        @hasSection('description')
                            <p class="mt-2 text-sm text-gray-500">
                                @yield('description')
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3">
                        @yield('actions')
                    </div>
                </div>

                <x-alert />

                @yield('content')

            </main>

            @include('partials.footer')

        </div>
    </div>

</body>
</html>
