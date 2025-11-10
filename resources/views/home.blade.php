<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Home</title>
</head>
<body>
    <div class="py-3 bg-gray-500 text-white flex">
        <ul class="w-full max-w-5xl mx-auto flex gap-3 items-center">
            <li><a href="{{url('/')}}">Home</a></li>
            <li><a href="{{url('/')}}/customer/create">Register</a></li>
            <li><a href="{{url('/')}}/customer/view">Customer</a></li>
        </ul>
    </div>
</body>
</html>