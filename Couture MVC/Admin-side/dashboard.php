<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard – Amel Super Styles</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@300;400;500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Jost", sans-serif;
            background: #f8f8f8;
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            background: black;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 40px 25px;
        }

        .sidebar h2 {
            font-family: "Bodoni Moda", serif;
            font-weight: 600;
            margin-bottom: 40px;
            font-size: 32px;
        }

        .sidebar a {
            color: #ddd;
            display: block;
            font-size: 18px;
            padding: 12px 0;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            color: white;
            transform: translateX(5px);
        }
        .content {
            margin-left: 260px;
            padding: 40px;
        }

        .page-title {
            font-family: "Bodoni Moda", serif;
            font-size: 46px;
            margin-bottom: 30px;
        }

        .dash-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .dash-card:hover {
            transform: translateY(-5px);
        }

        .dash-card h3 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .dash-card p {
            color: #555;
        }

        .btn-black {
            background: black;
            color: white;
            border-radius: 8px;
            padding: 10px 20px;
            text-decoration: none;
        }

        .btn-black:hover {
            background: #333;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Amel Super Styles</h2>

        <a href="#">Dashboard</a>
        <a href="enregistrer_tissu.php">Tissu Management</a>
        <a href="enregistrer_client.php">Command Management</a>
        <a href="stock.php ">Stock</a>
        <a href="liste_clients.php">Clients</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h1 class="page-title">Dashboard</h1>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="dash-card">
                    <h3>Tissu Management</h3>
                    <p>Manage tissu stock, add new tissu, update quantity, and organize materials for the atelier.</p>
                    <a href="enregistrer_tissu.php" class="btn-black">Manage Tissu</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="dash-card">
                    <h3>Command Management</h3>
                    <p>View client orders, track status, and manage sewing commands for each customer.</p>
                    <a href="enregistrer_client.php" class="btn-black">Manage Commands</a>
                </div>
            </div>

        </div>

        <div class="row mt-4 g-4">

            <div class="col-md-6">
                <div class="dash-card">
                    <h3>Stock Overview</h3>
                    <p>Visual overview of all materials and available quantities.</p>
                    <a href="stock.php" class="btn-black">View Stock</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="dash-card">
                    <h3>Client List</h3>
                    <p>View all clients, add new clients, and see all their commandes.</p>
                    <a href="liste_clients.php" class="btn-black">View Clients</a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
