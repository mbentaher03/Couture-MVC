<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title ?> – Amel Super Styles</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@300;400;500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #111111;
            --secondary-color: #F9F6F3;
            --black-color: #111111;
            --dark-color: #353535;
            --light-color: #fdfdfd;
        }

        body {
            font-family: "Jost", sans-serif;
            margin: 0;
            padding: 0;
            background: url('<?= $background_image ?>') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .bg-overlay {
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            min-height: 100vh;
            padding: 50px 0;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .page-title {
            font-family: "Bodoni Moda", serif;
            font-size: 3rem;
            font-weight: 600;
            color: #222;
            text-align: center;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .table-form {
            width: 100%;
            border-collapse: collapse;
        }

        .table-form td {
            padding: 15px 10px;
            color: #333;
            font-weight: 500;
            font-size: 16px;
        }

        .table-form input,
        .table-form select,
        .table-form textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
            background: #f8f9fa;
        }

        .table-form input:focus,
        .table-form select:focus,
        .table-form textarea:focus {
            border-color: #000;
            outline: none;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #000 0%, #333 100%);
            color: white;
            border: none;
            font-size: 16px;
            font-weight: 500;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #333 0%, #000 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .video-section {
            margin-top: 40px;
            text-align: center;
        }

        .video-placeholder {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .play-btn {
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .play-btn:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="bg-overlay">
        <div class="container">
            <?= $content ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>