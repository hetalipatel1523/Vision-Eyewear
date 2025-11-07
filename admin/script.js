// Function to toggle the menu
function toggleMenu() {
  var menu = document.querySelector('.menu');
  menu.classList.toggle('active');
}

// Event listener for the menu button
document.getElementById('cart-btn').addEventListener('click', toggleMenu);

document.addEventListener('click', function (event) {
  var menu = document.querySelector('.menu');
  var menuButton = document.getElementById('cart-btn');
  
  // Check if the click did not occur within the menu or the menu button
  if (!menu.contains(event.target) && event.target !== menuButton) {
      menu.classList.remove('active');
  }
});
