<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Log</title>
    <link rel="icon" href="{{ asset('images/favivon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --main-color: #E279A5;
            --main-dark: #602BB6;
            --page-bg: #0f172a;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--page-bg);
        }

        .navbar {
            background: linear-gradient(90deg, var(--main-dark), var(--main-color)) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-link {
            transition: opacity 0.2s;
            opacity: 0.85;
        }

        .nav-link:hover {
            opacity: 1;
        }

        h2,
        h4 {
            color: white;
        }

        .btn-outline-dark {
            color: #e5e7eb;
            border-color: #E279A5;
        }

        .btn-outline-dark:hover,
        .btn-outline-dark.active {
            background-color: #E279A5;
            border-color: #E279A5;
            color: white;
        }

        .btn-primary,
        .btn-success {
            background-color: var(--main-color);
            border-color: var(--main-color);
            border-radius: 8px;
        }

        .btn-primary:hover,
        .btn-success:hover {
            background-color: var(--main-dark);
            border-color: var(--main-dark);
        }

        .btn-secondary {
            border-radius: 8px;
        }

        .table {
            --bs-table-bg: #0f172a;
            --bs-table-color: #e5e7eb;
            --bs-table-striped-bg: #1e293b;
            --bs-table-striped-color: #e5e7eb;
            --bs-table-hover-bg: #334155;
            --bs-table-hover-color: #ffffff;
            --bs-table-border-color: #E279A5;

            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 15px #E279A5;
            border: 2px solid #E279A5;
        }

        .card {
            --bs-card-bg: #1e293b;
            --bs-card-color: #e5e7eb;
            --bs-card-border-color: #E279A5;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(226, 121, 165, 0.5);
        }

        .form-label {
            color: #e5e7eb;
        }

        .form-control,
        .form-select {
            background-color: #0f172a;
            color: #e5e7eb;
            border: 1px solid #475569;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-select,
        input[type="date"] {
            color-scheme: dark;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0f172a;
            color: #e5e7eb;
        }

        .table thead {
            background-color: var(--main-color);
            color: white;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 0.6rem 0.8rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--main-color);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.2);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('books.index') }}">
                <img src="{{ asset('images/favivon.png') }}" alt="Library Log logo" height="36" class="me-2">
                Library Log
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('books.index') }}">Books</a>
                {{-- Update these on Day 4 --}}
                <a class="nav-link" href="{{ route('borrowings.create') }}">Borrow a Book</a>
                <a class="nav-link" href="{{ route('borrowings.index') }}">Borrowing Log</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>

</html>