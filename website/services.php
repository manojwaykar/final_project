<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style type="text/css">
        .services {
    padding: 50px 20px;
    text-align: center;
    background-color: #f5f3e7;
}

.services h2 {
    font-size: 2.5em;
    margin-bottom: 30px;
    color: #4b3832;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.service-item {
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    padding: 20px;
    transition: transform 0.3s ease;
}

.service-item:hover {
    transform: translateY(-10px);
}

.service-item img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
}

.service-item h3 {
    font-size: 1.5em;
    margin-bottom: 10px;
    color: #6c4a3c;
}

.service-item p {
    font-size: 1em;
    color: #333;
}

    </style>
</head>
<body>
    <section class="services" id="services">
        <h2>Our Services</h2>
        <div class="service-grid">
            <div class="service-item">
                <img src="dine.jpg" alt="Dine-In Experience" />
                <h3>Dine-In Experience</h3>
                <p>Enjoy a comfortable and cozy dine-in experience with a wide variety of delicious meals and beverages.</p>
            </div>
            <div class="service-item">
                <img src="take.jpg" alt="Takeaway Service" />
                <h3>Takeaway Service</h3>
                <p>In a hurry? Grab your favorite meal on the go with our fast and convenient takeaway service.</p>
            </div>
            <div class="service-item">
                <img src="online.jpg" alt="Online Ordering" />
                <h3>Online Ordering</h3>
                <p>Order your meals online through our website and enjoy doorstep delivery within minutes.</p>
            </div>
            <div class="service-item">
                <img src="catering.jpg" alt="Catering for Events" />
                <h3>Catering for Events</h3>
                <p>We offer catering services for all kinds of events, providing delicious food that your guests will love.</p>
            </div>
        </div>
    </section>
</body>
</html>