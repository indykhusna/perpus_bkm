<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css" integrity="sha512-34D/wM73O17sX9e8jKj2/Lg2v5NfC1L6XF2c8q0+hL1b5F5zN0eG/d2/J3hL5w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            background-color: #f0f2f5; /* Light grey background */
            /* padding-top will be added in index.php */
        }

        .container-fluid {
            margin-top: 0; /* Ensure no extra margin-top here */
        }

        .sidebar h4 {
            font-size: 1.25rem;
            margin-bottom: 20px;
            color: #333;
        }

        .nav-item a {
            font-size: 1rem;
            color: #333;
            padding: 10px 15px;
        }

        .nav-item a:hover {
            background-color: #e9ecef;
            color: #336699 !important;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        .nav-item a.active {
            background-color: #e0e0e0;
            color: #343a40;
            border-left: 5px solid #007bff;
        }

    </style>
</head>

<body>