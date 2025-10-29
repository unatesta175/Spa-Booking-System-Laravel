window.addEventListener('scroll', function() {
    var navbar = document.querySelector('.sticky-navbar');

    // Add shadow if scrolled down more than 50px, remove it if at the top
    if (window.scrollY > 50) {
        navbar.classList.add('navbar-shadow');
    } else {
        navbar.classList.remove('navbar-shadow');
    }
});


