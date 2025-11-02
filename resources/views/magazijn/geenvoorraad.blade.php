@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leverings Informatie - Jamin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <div class="container d-flex justify-content-center mt-5">
        <div class="card shadow-lg w-75 text-center p-4">
            <h1 class="mb-4">Leverings Informatie</h1>

            <p class="fs-5">
                Er is van dit product op dit moment <strong>geen voorraad aanwezig</strong>.<br>
                De verwachte eerstvolgende levering is:
                <strong>
                    {{ $volgendeLevering ? \Carbon\Carbon::parse($volgendeLevering)->format('d-m-Y') : 'onbekend' }}
                </strong>.
            </p>

            <p class="text-secondary mt-3">Je wordt automatisch teruggestuurd naar het magazijnoverzicht...</p>
        </div>
    </div>

    <script>
        // Automatische redirect na 4 seconden
        setTimeout(() => {
            window.location.href = "{{ route('magazijn.index') }}";
        }, 4000);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
