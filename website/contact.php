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
    <style type="text/css">

.contactus {
    text-align: center;
}

.contactus img {
    margin-bottom: 20px;
}

.contactus h2 {
    color: black;
    margin-bottom: 20px;
}

.contactus form {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.contactus input, .contactus textarea {
    border-radius: 5px;
    font-size: 16px;
    border: 2px solid grey;
}

.contactus button {
    padding: 12px 20px;
    background-color: grey;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.3s ease;
}

.contactus button:hover {
    background-color: transparent;
    color: black;
}

.contactus p {
    margin-top: 15px;
    font-size: 12px;
    color: black;
}

.contactus-page .footer {
    margin-top: 30px;
    text-align: center;
    color: #fff;
    background-color: #6B4226;
    padding: 20px;
}

.contactus-page .footer-content h3 {
    margin-bottom: 10px;
    color: black;
}

.contactus-page .footer-content p {
    margin: 5px 0;
}

.contactus-page .social-icons a {
    color: #fff;
    margin: 0 10px;
    text-decoration: none;
    font-size: 20px;
    transition: transform 0.3s;
}

.contactus-page .social-icons a:hover {
    transform: scale(1.2);
}

@media (max-width: 480px) {
    .contactus {
        padding: 15px;
        margin: 10px;
        width: 95%;
    }
}


</style>
</head>
<body>
    <section class="contactus">
        <div>
            <img src="CafeLogo.png"/>
        </div>
        <div style="line-height: 10px;">
            <h2>Contact Us</h2>
            <form action="contact_form.php" method="post">
                <input type="text" name="name" id="name" placeholder="Enter Name" style="margin-top: 10px;" required>
                <br>
                <input type="email" name="email" placeholder="Enter your email" id="contact" style="margin-top: 10px;" required>
                <br>
                <textarea name="message" placeholder="Your message here" style="margin-top: 10px;" required></textarea>
                <br>
                <button type="submit" style="margin-top: 5px;">Submit</button>
                <p>© Patil's Café</p>
            </form>
        </div>
        <footer class="footer">
            <div class="footer-content">
                <h3>Follow Us</h3>
                <p>+91 99756 37962</p>
                <p>waykarmanoj012@gmail.com</p>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </footer>
    </section>
</body>
</html>