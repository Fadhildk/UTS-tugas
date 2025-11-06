 {{-- Muhammad Fadhil Malikul S 41523010166 --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Frames</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="container my-4">

    <div class="row mb-2">
        <div class="col-12 first-frame text-white fw-bold p-3 text-center">
            First Frame: Name and address
        </div>
    </div>

    <div class="row g-2 mb-2">
        <div class="col-md-6 frame-mid p-3">
            <p class="fw-bold mb-1">Second frame</p>
            <p class="fw-semibold">Bulleted list of qualifications</p>
            <ul>
                <li>Sarjana Komputer (S.Kom)</li>
                <li>Web Developer</li>
                <li>Bootstrap & Laravel Expert</li>
            </ul>
        </div>
        <div class="col-md-6 frame-mid p-3">
            <p class="fw-bold mb-1">Third frame</p>
            <p class="fw-semibold">Links to favourite sites</p>
            <ul>
                <li><a href="https://www.google.com" target="_blank">Google</a></li>
                <li><a href="https://www.github.com" target="_blank">GitHub</a></li>
                <li><a href="https://www.youtube.com" target="_blank">YouTube</a></li>
            </ul>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-md-4 frame-bottom p-3 text-center">
            <p class="fw-bold mb-1">Fourth frame</p>
            <marquee>Scrolling message: Welcome to my portfolio!</marquee>
        </div>

        <div class="col-md-4 frame-bottom p-3 text-center">
            <p class="fw-bold mb-1">Fifth frame</p>
            <p class="blinking">Blinking reminders</p>
        </div>

        <div class="col-md-4 frame-bottom p-3 text-center">
            <p class="fw-bold mb-1">Sixth frame</p>
            <img src="{{ asset('pei.webp') }}" alt="Image" class="img-fluid rounded">
        </div>
    </div>

    
    <div class="d-flex justify-content-end mt-3">
        <a class="btn btn-outline-secondary" href="{{ route('uts.b') }}">Next →</a>
    </div>

</body>
</html>
