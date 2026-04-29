<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>prodotti</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
        }

        .container {
            display: flex;
            gap: 20px;
            padding: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background: white;
            width: 250px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .card h3 {
            margin-top: 0;
            color: #333;
        }

        .card p {
            color: #666;
            font-size: 14px;
        }

    </style>

</head>


<body>
    <h3>questi sono i nostri prodotti</h3>
    <div class="container">

    <div class="card">
        <h3>Titolo Card 1</h3>
        <p>Questo è un esempio di contenuto della card.</p>
    </div>

    <div class="card">
        <h3>Titolo Card 2</h3>
        <p>Questo è un altro placeholder di esempio.</p>
    </div>

    <div class="card">
        <h3>Titolo Card 3</h3>
        <p>Testo dimostrativo per la card.</p>
    </div>

</div>

</body>
</html>