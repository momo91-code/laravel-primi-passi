<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LARAVEL</title>
    <title>Home</title>

    <style>
        .navbar {
            display: flex;
            justify-content: space-between;
            background: #222;
            padding: 15px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
        }
    </style>

</head>
<body>
 <div class="navbar">
    <div class="home">
        <div>
            <a href="{{ route('products') }}">Products</a>
            <a href="{{ route('ourStory') }}">Our story</a>
            <a href="{{ route('contactUs') }}">Contact us</a>
        </div>
    </div>
</div>
    <h1>Home Page</h1>


</body>
</html>