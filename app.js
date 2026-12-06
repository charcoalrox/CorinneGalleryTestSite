// Open/close hamburger button navigation menu when button is clicked
function openBurgerMenu(y) {

    // Fade burger into "x"
    y.classList.toggle("change");

    // Toggle between displaying overlay and hiding it
    var x = document.getElementById("burger-contents");

    if (getComputedStyle(x).display === "none") {
        x.style.display="block";
    } else {
        x.style.display = "none";
    }
} 


// close hamburger button nav menu when anything else is clicked
function closeBurger(event) {

    var burgerButton = document.getElementById("burger-family");
    var burgerOverlay = document.getElementById("burger-contents");

    // Close burger contents overlay if something other than itself was clicked
    if (!burgerOverlay.contains(event.target) && !burgerButton.contains(event.target)){
        burgerOverlay.style.display = "none";
        burgerButton.classList.toggle("change", false);
    }
} 

// Hide gallery art piece when anywhere on the screen is clicked
function hideElement(self){
    self.style.display="none";
}