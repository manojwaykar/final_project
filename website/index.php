<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="CafeLogo.png"/>
    <title>Route To Cafe-Order Now!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+VN:wght@100..400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <div class="homemain" style="background-image: url(homeback.jpg); background-size: cover; height: 100vh;">
        <div id="nav">
            <div class="logo">
                <i class="fa-solid fa-mug-saucer"></i>
                <h1 class="route">Route To Cafe!</h1>
            </div>
            <div class="options">
                <button class="li"><a>Home</a></button>
                <button class="li"><a>Menu</a></button>
                <button class="li"><a href="#services">Services</a></button>
                <button class="li"><a href="gallery.php">Gallery</a></button>
                <button class="li"><a href="#contactus">Contact</a></button>
            </div>
        </div>
        <div class="body">
            <h1>From your Breakfast to Breaks</h1>
            <p>We promise you a wholesome experience with delicious and healthy meals at Patil Cafe, a trendy representation of Patil's authenticity. With your piping hot Patil Chai, try tasty and pocket friendly dishes for breakfast, brunch, lunch, snacks and dinner. With a belief in quality and quantity, our doors open for you at 6:00 AM every morning!</p>
            <div class="menu" id="menu">
                <h2>Featured Menu</h2>
                <div class="menu-grid">
                    <div class="menu-item">
                        <img src="classicespresso.jpg"/>
                        <h3>Classic Espresso</h3>
                        <p>Rich and creamy espresso shot.</p>
                    </div>
                    <div class="menu-item">
                        <img src="burger.jpg"/>
                        <h3>Cheese Burger</h3>
                        <p>Juicy grilled burger with melted cheese.</p>
                    </div>
                    <div class="menu-item">
                        <img src="fluffypancakes.jpg"/>
                        <h3>Fluffy Pancakes</h3>
                        <p>Soft pancakes served with honey and fruits.</p>
                    </div>
                </div>
                <div id="order"><button><a>Order Now!</a></button></div>
            </div>
        </div>
    </div>

    <section class="services" id="services">
        <?php include 'services.php' ?>
    </section>

    <section class="contactus" id="contactus">
        <?php include 'contact.php'?>
    </section>

    <script src="cafe.js"></script>
</body>
</html>