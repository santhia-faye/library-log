<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book Borrowing Log</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --forest-green: #14532D;
            --emerald-green: #166534;
            --light-green: #F0FDF4;
            --sage-green: #DCFCE7;
        }

        body {
            background-color: var(--light-green);
            color: #1F2937;
            font-family: Arial, sans-serif;
        }

        /* Navigation */
        .navbar {
            background-color: var(--forest-green) !important;
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.3px;
        }

        .navbar .nav-link {
            color: #E5F5E9 !important;
            margin-left: 10px;
        }

        .navbar .nav-link:hover {
            color: #86EFAC !important;
        }

        /* Buttons */
        .btn-primary,
        .btn-success {
            background-color: var(--emerald-green);
            border-color: var(--emerald-green);
        }

        .btn-primary:hover,
        .btn-success:hover {
            background-color: var(--forest-green);
            border-color: var(--forest-green);
        }

        /* Headings */
        h1, h2, h3, h4 {
            color: var(--forest-green);
        }

        /* Cards and tables */
        .card {
            border: 1px solid #D1E7D7;
            border-radius: 10px;
        }

        .table thead th {
            background-color: var(--forest-green);
            color: white;
        }

        .table-success {
            background-color: var(--sage-green);
        }

        /* Form controls */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--emerald-green);
            box-shadow: 0 0 0 0.2rem rgba(22, 101, 52, 0.15);
        }

        /* Links */
        a {
            color: var(--emerald-green);
        }

        /* Alerts */
        .alert-success {
            background-color: var(--sage-green);
            color: var(--forest-green);
            border-color: #BBF7D0;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <!-- Library Title -->
        <a class="navbar-brand text-uppercase fs-4 fw-bold"
           href="{{ route('books.index') }}">
            LIBRARY BOOK BORROWING
        </a>

        <!-- Navigation Links -->
        <div class="navbar-nav ms-auto align-items-center">
            <a class="nav-link text-uppercase fw-semibold px-3"
               href="{{ route('books.index') }}">
                Book Collection
            </a>

            <a class="nav-link text-uppercase fw-semibold px-3"
               href="{{ route('borrowings.create') }}">
                Book Borrowing
            </a>

            <a class="nav-link text-uppercase fw-semibold px-3"
               href="{{ route('borrowings.index') }}">
                Borrowing Records
            </a>
        </div>

    </div>
</nav>

    <main class="container py-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
