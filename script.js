//navbar
const hamburger_menu = document.querySelector(".header .navbar .hamburger-menu");
const navbar = document.querySelector(".header .navbar");
const links = document.querySelectorAll(".header .navbar .links a");

function preventDefault(e) {
    e.preventDefault();
}

function closeMenu() {
    navbar.classList.remove("open");
}

hamburger_menu.addEventListener("click", () => {
    if(!navbar.classList.contains("open")) {
        navbar.classList.add("open");
    }
    else {
        closeMenu();
    }
})

links.forEach( link => link.addEventListener("click", () => closeMenu()))


document.onscroll = () => {
    if(window.scrollY > 0) {
        document.querySelector('.header').classList.add('active');
    } else {
        document.querySelector('.header').classList.remove('active');
    }
}

document.onload = () => {
    if(window.scrollY > 0) {
        document.querySelector('.header').classList.add('active');
    } else {
        document.querySelector('.header').classList.remove('active');
    }
}


let currentBackgroundIndex = 0;

function changeBackground(index) {
    const home = document.getElementById('home');
    let home_backgrounds = [
        '/images/hero.jpg',
        '/images/decking.jpg',
        '/images/blockpaving.jpg'
    ];
    let blockpaving_backgrounds = [
        '/images/blockpaving/img1.jpg',
        '/images/blockpaving/img2.jpg',
        '/images/blockpaving/img3.jpg'
    ];
    let decking_backgrounds = [
        '/images/decking.jpg',
        '/images/decking/img1.jpg',
        '/images/decking/img2.jpg'
    ];
    let driveways_backgrounds = [
        '/images/blockpavinginfo.jpg',
        '/images/tarmac.jpg',
        '/images/tarmacinfo.jpg'
    ];
    let patios_backgrounds = [
        '/images/patios.jpg',
        '/images/patios/img1.jpg',
        '/images/patios/img2.jpg',
    ];
    let tarmac_backgrounds = [
        '/images/tarmac.jpg',
        '/images/tarmac/img1.jpg',
        '/images/tarmac/img2.jpg'
    ];
    
    if (home.getAttribute('data-page') == 'home') {
        home.style.background = `linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('${home_backgrounds[index]}') no-repeat`;
    }
    else if (home.getAttribute('data-page') == 'blockpaving') {
        home.style.background = `linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('${blockpaving_backgrounds[index]}') no-repeat`;
    }
    else if (home.getAttribute('data-page') == 'decking') {
        home.style.background = `linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('${decking_backgrounds[index]}') no-repeat`;
    }
    else if (home.getAttribute('data-page') == 'driveways') {
        home.style.background = `linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('${driveways_backgrounds[index]}') no-repeat`;
    }
    else if (home.getAttribute('data-page') == 'patios') {
        home.style.background = `linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('${patios_backgrounds[index]}') no-repeat`;
    }
    else if (home.getAttribute('data-page') == 'tarmac') {
        home.style.background = `linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('${tarmac_backgrounds[index]}') no-repeat`;
    }
    home.style.animation = 'fadeIn 1s';
    setTimeout(function(){
        home.style.animation = 'none';
    }, 1000);
}

document.getElementById('prevBtn').addEventListener('click', function() {
    currentBackgroundIndex = currentBackgroundIndex - 1;
    if (currentBackgroundIndex == -1) {
        currentBackgroundIndex = 2;
    }
    changeBackground(currentBackgroundIndex);
});

document.getElementById('nextBtn').addEventListener('click', function() {
    if (currentBackgroundIndex == 2) {
        currentBackgroundIndex = -1;
    }
    currentBackgroundIndex = currentBackgroundIndex + 1;
    changeBackground(currentBackgroundIndex);
});

// Initial background
changeBackground(currentBackgroundIndex);

function nextBackground() {
    if (currentBackgroundIndex == 2) {
        currentBackgroundIndex = -1;
    }
    currentBackgroundIndex = currentBackgroundIndex + 1;
    changeBackground(currentBackgroundIndex);
}
setInterval(nextBackground, 10000);