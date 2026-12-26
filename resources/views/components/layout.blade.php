<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Uploader</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>
    <nav>
        <a href="{{ route('pictures.index') }}">Home</a>
        <a href="{{ route('pictures.create') }}">Create</a>
        <a href=""></a>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>
</html>