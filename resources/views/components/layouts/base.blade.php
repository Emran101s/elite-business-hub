@props(['title' => null, 'description' => 'ORBIT is an event operating system for planning, people, clients and documents.'])
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title ? $title.' · ' : '' }}ORBIT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-outer font-sans text-ink antialiased">
    {{ $slot }}
    <x-ui.confirm-dialog />
</body>
</html>
