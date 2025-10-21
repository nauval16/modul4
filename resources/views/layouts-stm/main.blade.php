<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Layanan - Smart Traffic Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->
    {{-- {{ $activePage = 'layanan' }} --}}
    @include('components-stm/navbar')

    <!-- Isi -->
    <main>
      @yield('content')
    </main>

    <!-- FOOTER -->
    @include('components-stm/footer')

</body>

</html>