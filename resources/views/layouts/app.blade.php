<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            background:#f8f9fa;
        }

        /* Product List Page */
        .product-card{
            transition:.3s;
            border:none;
            border-radius:12px;
            overflow:hidden;
        }

        .product-card:hover{
            transform:translateY(-6px);
            box-shadow:0 10px 20px rgba(0,0,0,.15);
        }

        .product-img{
            height:220px;
            object-fit:cover;
        }

        .price{
            color:#198754;
            font-size:22px;
            font-weight:bold;
        }

        .rating{
            color:#ffc107;
        }

        /* Cart Page Styling */
        .cart-card{
            border:none;
            border-radius:12px;
        }

        .product-img{
            width:80px;
            height:80px;
            object-fit:cover;
            border-radius:8px;
        }

        .summary-card{
            position:sticky;
            top:20px;
        }

        .qty-input{
            width:70px;
        }
    </style>
</head>
    <body>
        @yield('content')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
