<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkLine</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-[#D8D87A] min-h-screen">

    <div class="bg-white py-3 text-center">
        <h1 class="text-4xl font-bold">LinkLine</h1>
    </div>

    <div class="flex flex-col items-center justify-center mt-12">

        <h2 class="text-5xl text-center mb-10">
            Welcome to the <br>
            LinkLine!
        </h2>

        <div class="flex flex-col gap-4">

            <a href="{{ route('login') }}"
               class="bg-white px-12 py-3 text-3xl text-center shadow">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="bg-lime-400 px-12 py-3 text-3xl text-center shadow">
                Register
            </a>

        </div>

    </div>

</body>
</html>