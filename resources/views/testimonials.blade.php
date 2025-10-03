<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/hello.css') }}">
</head>
</head>
<body>
    <nav>
        <a href="/">Home</a> | 
        <a href="/testimonials">Testimonials</a> | 
        <a href="/products">Products</a> | 
        <a href="/contact">Contact</a>
    </nav>

    <h1>{{ $title }}</h1>

    <div class="testimonials">
        <div class="testimonial-card">
            <img src="https://cdn.nba.com/headshots/nba/latest/1040x760/2544.png" alt="Lebron James">
            <p>"Best coffee in town!"</p>
            <h4>– Lebron James</h4>
        </div>
        <div class="testimonial-card">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/ae/Michael_Jordan_in_2014.jpg" alt="Michael Jordan">
            <p>"Love the ambience and staff."</p>
            <h4>– Michael Jordan</h4>
        </div>
        <div class="testimonial-card">
            <img src="https://cdn.nba.com/headshots/nba/latest/1040x760/201939.png" alt="Stephen Curry">
            <p>"Perfect spot to chill and relapse."</p>
            <h4>– Stephen Curry</h4>
        </div>
    </div>
</body>
</html>
