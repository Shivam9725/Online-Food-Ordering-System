function addToCartAlert() {
    alert("Item added to cart!");
}
function validateContactForm() {

    var name = document.getElementById("contact_name").value;
    var email = document.getElementById("contact_email").value;
    var message = document.getElementById("contact_message").value;

    // Name validation
    if (name.trim() === "") {
        alert("Please enter your name");
        return false;
    }

    // Email validation
    var emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if (!email.match(emailPattern)) {
        alert("Please enter a valid email address");
        return false;
    }

    // Message validation
    if (message.trim() === "") {
        alert("Please enter your message");
        return false;
    }

    if (message.length < 10) {
        alert("Message must be at least 10 characters long");
        return false;
    }

    return true; // allow form submission
}
function searchFood() {
    var input = document.getElementById("searchInput").value.toLowerCase();
    var foodCards = document.getElementsByClassName("food-card");

    for (var i = 0; i < foodCards.length; i++) {
        var foodName = foodCards[i].getElementsByClassName("food-name")[0].innerText.toLowerCase();

        if (foodName.includes(input)) {
            foodCards[i].style.display = "block";
        } else {
            foodCards[i].style.display = "none";
        }
    }
}
function updateCartCount() {
    let cartCount = document.getElementById("cart-count");

    if (cartCount) {
        let current = parseInt(cartCount.innerText);
        cartCount.innerText = current + 1;
    }
}
document.addEventListener("DOMContentLoaded", () => {
    let cards = document.querySelectorAll(".food-card, .admin-card, .contact-card");
    cards.forEach((card, i) => {
        card.style.animationDelay = (i * 0.1) + "s";
    });
});
