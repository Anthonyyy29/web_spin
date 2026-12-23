@props(['title' => 'STRFM Esa Unggul', 'bodyClass' => '', 'standalone' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/img/logo-strfm.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Shrikhand&family=Titan+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="@versionedAsset('assets/css/spin.css')">
    @stack('styles')
</head>
<body class="{{ $bodyClass }}">
    @unless ($standalone)
        <x-public.navbar />
    @endunless

    <main>{{ $slot }}</main>

    @unless ($standalone)
        <x-public.footer />
    @endunless

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: "success",
                title: "Success!",
                text: @json(session('success')),
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({
                icon: "error",
                title: "Error!",
                text: @json(session('error')),
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif
    @unless ($standalone)
        <script src="@versionedAsset('assets/js/searchpodcast.js')"></script>
    @endunless
    @stack('scripts')
</body>
</html>
