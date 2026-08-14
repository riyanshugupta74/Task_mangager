<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Task Manager</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body { 
            background-color: #fdfbfb;
            background-image: radial-gradient(#ced4da 2px, transparent 2px);
            background-size: 30px 30px;
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
            padding-bottom: 2rem;
            min-height: 100vh;
        }
        .navbar { 
            background-color: #0d6efd !important; /* Standard Bootstrap blue */
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-brand { color: #fff !important; font-weight: bold; }
        .card { 
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-top: 20px;
        }
        .badge { font-weight: normal; padding: 0.5em 0.8em; border-radius: 4px; }
        .table th { background-color: #f8f9fa; font-weight: bold; color: #333; }
        .table td { vertical-align: middle; }
        .btn { border-radius: 4px; }
        .btn-action { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
        .empty-state { padding: 3rem 1rem; text-align: center; color: #666; background-color: #f8f9fa; border-radius: 4px; margin: 1rem; }
        .h3 { color: #333; margin-top: 1rem; }
        /* Simple form styling */
        .form-control, .form-select {
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 0.5rem 0.75rem;
        }
    </style>
    <!-- Basic Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('tasks.index') }}">Task Manager</a>
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
