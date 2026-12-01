<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand text-white" href="#">Profile Mahasiswa</a>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white text-center py-4">
                        <h2 class="card-title mb-0">Profile Mahasiswa</h2>
                        <center><img src="https://img2.beritasatu.com/cache/beritasatu/960x620-3/2024/05/1719575215-400x400.webp"
                        alt="Profile Image" class="img-fluid rounded-circle mt-3" style="width: 150px; height: 150px; object-fit: cover;"></center>
                    </div>
                    <div class="card-body px-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>Nama:</strong> {{ $mahasiswa['nama'] }}
                            </li><li class="list-group-item">
                                <strong>Nim:</strong> {{ $mahasiswa['nim'] }}
                            </li>
                            <li class="list-group-item">
                                <strong>Program Studi:</strong> {{ $mahasiswa['prodi'] }}
                            </li>
                            <li class="list-group-item">
                                <strong>Kampus:</strong> {{ $mahasiswa['kampus'] }}
                            </li>
                            <li class="list-group-item">
                                <strong>Email:</strong> {{ $mahasiswa['email'] }}
                            </li>
                            <li class="list-group-item">
                                <strong>Status:</strong> {{ $mahasiswa['status'] }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <footer class="bg-white text-center py-3 mt-auto">
            <p class="mb-0">&copy; 2026 Profile Mahasiswa. All rights reserved.</p>
        </footer>
    </body>
</html>