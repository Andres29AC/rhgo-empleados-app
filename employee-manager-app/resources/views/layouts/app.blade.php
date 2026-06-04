<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>RHgo24 - {{ __('Employees Management') }}</title>

    <!-- Google Fonts - Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Bootstrap 4 CSS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Custom Premium Styles -->
    <style>
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --bg-dark: #121212;
            --card-bg-dark: #1e1e1e;
            --border-color: #2d2d2d;
            --text-muted-dark: #a0a0a0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f4f6f9;
            color: #333;
            transition: background-color 0.3s ease;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            background-color: #ffffff;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #ebebeb;
            padding: 1.5rem 1.5rem 1rem;
            font-weight: 600;
        }

        .btn {
            border-radius: 10px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
        }

        .btn-icon {
            padding: 0.35rem 0.5rem;
            border-radius: 8px;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            height: auto;
            border: 1px solid #ced4da;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
        }

        .form-group label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table tr {
            border-radius: 12px;
            background-color: #fff;
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.002);
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        .table th {
            border: none;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.8px;
            color: #6c757d;
            font-weight: 700;
            padding: 0.85rem 0.75rem;
        }

        .table td {
            border: none;
            padding: 0.85rem 0.75rem;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .table tr td:first-child, .table tr th:first-child {
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }

        .table tr td:last-child, .table tr th:last-child {
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .avatar-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            color: white;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Form validation styles for jQuery Validate */
        label.error {
            color: #dc3545;
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 0.25rem;
            display: block;
        }
        input.error, select.error {
            border-color: #dc3545;
        }
    </style>

    @yield('styles')
</head>
<body class="d-flex flex-column h-100">
    <div id="app" class="flex-shrink-0">
        @include('partials.navbar')
        @include('partials.sidebar')

        <main class="py-4">
            <div class="container-fluid px-md-5">
                @yield('content')
            </div>
        </main>
    </div>

    @include('partials.footer')

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- jQuery Validation Plugin CDN -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>

    <!-- Popper and Bootstrap 4 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Global AJAX CSRF Setup -->
    <script>
        $(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Configurar localización en español para jQuery Validation
            if ($.validator && "{{ app()->getLocale() }}" === 'es') {
                $.extend($.validator.messages, {
                    required: "Este campo es obligatorio.",
                    remote: "Por favor, rellene este campo.",
                    email: "Por favor, escriba una dirección de correo válida.",
                    url: "Por favor, escriba una URL válida.",
                    date: "Por favor, escriba una fecha válida.",
                    dateISO: "Por favor, escriba una fecha (ISO) válida.",
                    number: "Por favor, escriba un número válido.",
                    digits: "Por favor, escriba sólo dígitos.",
                    creditcard: "Por favor, escriba un número de tarjeta válido.",
                    equalTo: "Por favor, escriba el mismo valor de nuevo.",
                    extension: "Por favor, escriba un valor con una extensión aceptada.",
                    maxlength: $.validator.format("Por favor, no escriba más de {0} caracteres."),
                    minlength: $.validator.format("Por favor, no escriba menos de {0} caracteres."),
                    rangelength: $.validator.format("Por favor, escriba un valor entre {0} y {1} caracteres."),
                    range: $.validator.format("Por favor, escriba un valor entre {0} y {1}."),
                    max: $.validator.format("Por favor, escriba un valor menor o igual a {0}."),
                    min: $.validator.format("Por favor, escriba un valor mayor o igual a {0}."),
                    nifES: "Por favor, escriba un NIF válido.",
                    nieES: "Por favor, escriba un NIE válido.",
                    cifES: "Por favor, escriba un CIF válido."
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
