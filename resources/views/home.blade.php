<html>

<head>
    <title>Home</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <style>
        .portal-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }

        .portal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>

<body class="bg-dark text-white">
    <div class="top-bar">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Rational</a>
                @if (session('id'))
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('barang') }}">Products</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                            </li>
                        </ul>
                    </div>
                @else
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                @endif
            </div>
        </nav>
    </div>
    <div class="container mt-5">
        @include('partial.title')
        <!-- Welcome Section -->
        <h1>
            Welcome,
            @if (session('id'))
                <span class="text-primary fw-bold">{{ session('username') }}</span>
            @else
                Guest!
            @endif
        </h1>

        <p class="mt-3">
            This is the home page.
            @if (!session('id'))
                <br>
                To view more tools, please
                <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Log In</a>.
            @endif
        </p>

        <!-- Portal Section (only if logged in) -->
        @if (session('id'))
            <h5>
                Portals
            </h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="/barang" class="text-decoration-none">
                        <div class="card bg-dark text-white shadow-sm rounded-3 h-100 portal-card">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-box display-4 mb-2"></i>
                                <h5 class="card-title mb-0">Barang</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="/user" class="text-decoration-none">
                        <div class="card bg-dark text-white shadow-sm rounded-3 h-100 portal-card">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-person display-4 mb-2"></i>
                                <h5 class="card-title mb-0">User</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="/log" class="text-decoration-none">
                        <div class="card bg-dark text-white shadow-sm rounded-3 h-100 portal-card">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-bag-dash display-4 mb-2"></i>
                                <h5 class="card-title mb-0">Log</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <h5>
                    More tools will be avaible soon!
                </h5>
            </div>
        @endif
    </div>
</body>

</html>
