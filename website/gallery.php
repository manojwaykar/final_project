<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Gallery</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+VN:wght@100..400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"/>
    <style type="text/css">

.gallery-container {
    width: 90%;
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 40px;
    background: rgba(0, 0, 0, 0.6);
    border: 2px solid #FFD700;
    border-radius: 20px;
    margin: 20px;
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.5);
}

gallery-container h2 {
    font-size: 2.5rem;
    margin-bottom: 30px;
    color: #FFD700;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    width: 80%;
    margin-bottom: 30px;
}

.gallery-grid img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    transition: transform 0.5s ease;
}

.gallery-grid img:hover {
    transform: scale(1.05);
    cursor: pointer;
}

.back-button {
    display: inline-block;
    padding: 12px 20px;
    background: #FFD700;
    color: #000;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    transition: background 0.3s;
}

.back-button:hover {
    background: #e6c200;
}
.gallery-container h2 {
    font-size: 2.5rem;
    margin-bottom: 30px;
    color: #FFD700;
}
    </style>
</head>
<body>
    <div class="homemain" style="background-image: url(finalhome.jpg); background-size: cover; height: 100vh;">

        <div id="nav">
            <div class="logo">
                <i class="fa-solid fa-mug-saucer"></i>
                <h1 class="route">Route To Cafe!</h1>
            </div>
            <div class="options">
                <button class="li"><a href="index.php">Home</a></button>
                <button class="li"><a href="cafe.php">Menu</a></button>
                <button class="li"><a href="services.php">Services</a></button>
                <button class="li"><a href="gallery.php">Gallery</a></button>
                <button class="li"><a href="index.php">Contact</a></button>
            </div>
        </div>
        <div class="gallery-container">
            <h2>Our Gallery</h2>
            <div class="gallery-grid">
                <img src="dine.jpg" alt="Cafe Interior">
                <img src="catering.jpg" alt="Signature Coffee">
            </div>
            <a href="index.php" class="back-button">Back to Home</a>
        </div>
    </div>
</body>
</html>