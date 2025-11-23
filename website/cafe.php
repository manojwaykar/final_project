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
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css"/>
</head>
<body>
  <div class="main">
    <div id="nav">
      <div class="logo" style="display: flex;">
          <i class="fa-solid fa-mug-saucer"></i>
          <h1 class="route">Route To Cafe!</h1>
      </div>
      <div class="options">
          <button class="li">Home</button>
          <button class="li">Menu</button>
          <button class="li cart">Cart</button>
      </div>
    </div>
    <div style="width: 100%; line-height: 50px; margin-top: 70px;">
      <h1 class="explore"> Explore The Menu</h1>
    </div>
    <div class="menuitems">
      <div class="firstitem">
        <img src="coffee.jpg"/>
        <div class="content">
          <h1>Coffee</h1>
          <p>Cold Coffee -------- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Caramal coffee ------ &#8377 50    <button class="addBtn">Add</button></p>
          <p>Chocolate coffee ---- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Vanilla coffee ------ &#8377 50    <button class="addBtn">Add</button></p>
        </div>
      </div>
      <div class="firstitem">
        <img src="burger.jpg"/>
        <div class="content">
          <h1>Burger</h1>
          <p>Aloo Tikki Burger -------- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Veggie Patty Burger ------ &#8377 50    <button class="addBtn">Add</button></p>
          <p>Paneer Patty Burger ---- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Cheesy Paneer Burger ------ &#8377 50    <button class="addBtn">Add</button></p>
        </div>
      </div>
      <div class="firstitem">
        <img src="sandwich.jpg"/>
        <div class="content">
          <h1>Sandwich</h1>
          <p>Veg Cold Sandwich -------- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Grilled Veg Sandwich ------ &#8377 50    <button class="addBtn">Add</button></p>
          <p>Cheesy Grilled Sandwich ---- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Deluxe Sandwich ------ &#8377 50    <button class="addBtn">Add</button></p>
        </div>
      </div>
      <div class="firstitem">
        <img src="samosa.jpg"/>
        <div class="content">
          <h1>Chaat</h1>
          <p>Samosa Plate -------- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Tikki Plate ------ &#8377 50    <button class="addBtn">Add</button></p>
          <p>Chaat Papadi ---- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Dahi Puri ------ &#8377 50    <button class="addBtn">Add</button></p>
        </div>
      </div>
      <div class="firstitem">
        <img src="colddrink.jpg"/>
        <div class="content">
          <h1>Cold Drinks</h1>
          <p>Coke Zero(200ml) -------- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Pepsi(200ml) ------ &#8377 50    <button class="addBtn">Add</button></p>
          <p>Sprite(250ml) ---- &#8377 50  <button class="addBtn">Add</button></p>
          <p>Fanta(250ml) ------ &#8377 50    <button class="addBtn">Add</button></p>
        </div>
      </div>
    </div>
  </div>
  <script src="cafe.js"></script>
</body>
</html>