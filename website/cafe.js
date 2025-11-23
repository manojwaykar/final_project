let cart = {
    totalItems: 0,
    totalPrice: 0
};
const addButtons = document.querySelectorAll('.addBtn');
addButtons.forEach(button => {
    button.addEventListener('click', () => {
        cart.totalItems += 1;
        cart.totalPrice += 50;
        sessionStorage.setItem('totalItems', cart.totalItems);
        sessionStorage.setItem('totalPrice', cart.totalPrice);

        alert(`Item added! Total Items: ${cart.totalItems}, Total Price: ₹ ${cart.totalPrice}`);
    });
});
const cartButton = document.querySelector('.cart');
if (cartButton) {
    cartButton.addEventListener('click', () => {
        sessionStorage.setItem('totalItems', cart.totalItems);
        sessionStorage.setItem('totalPrice', cart.totalPrice);
        window.location.href = 'payment.php';
    });
}

if (document.title === 'Route To Cafe-Order Now!') {
    const totalItems = sessionStorage.getItem('totalItems') || 0;
    const totalPrice = sessionStorage.getItem('totalPrice') || 0;
    const totalItemsElement = document.getElementById('totalItems');
    const totalPriceElement = document.getElementById('totalPrice');

    if (totalItemsElement && totalPriceElement) {
        totalItemsElement.innerText = `Total Items: ${totalItems}`;
        totalPriceElement.innerText = `Total Amount to Pay: ₹${totalPrice}`;
    }
    window.proceedToPay = function () {
        alert('Payment Successful!');
        sessionStorage.clear();
        window.location.href = 'index.php';
    };
}
let navBtn = document.querySelectorAll(".li");
navBtn.forEach((button) => {
    button.addEventListener("click", ()=>{
        if(button.innerText === "Home"){
            window.location.href = "index.php";
            console.log("home");
        } else if(button.innerText === "Menu" ){
            window.location.href = "cafe.php";
            console.log("menu");
        } 
    });
});
let order = document.querySelector("#order");
order.addEventListener("click", ()=>{
    window.location.href = "cafe.php";
});
