const scrollToTopBtn = document.getElementById("scrollToTopBtn");
window.onscroll = function() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        scrollToTopBtn.style.display = "block";
    } else {
        scrollToTopBtn.style.display = "none";
    }
};

scrollToTopBtn.onclick = function() {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
};
let next = document.querySelector('.next');
let prev = document.querySelector('.prev');

next.addEventListener('click', function() {
    let items = document.querySelectorAll('.item');
    let slide = document.querySelector('.slide');
    
    if (items.length > 0) {
        slide.appendChild(items[0]); 
    }
});

prev.addEventListener('click', function() {
    let items = document.querySelectorAll('.item');
    let slide = document.querySelector('.slide');
    
    if (items.length > 0) {
        slide.insertBefore(items[items.length - 1], items[0]); 
    }
});

 document.addEventListener("DOMContentLoaded", function () {
    let modal = document.getElementById("orderModal");
    let closeBtn = document.querySelector(".close");

    let buttons = document.querySelectorAll(".blejbut");

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            modal.style.display = "flex";
        });
    });

    closeBtn.addEventListener("click", function () {
        modal.style.display = "none";
    });

    window.addEventListener("click", function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });
});
document.getElementById("getLocation").addEventListener("click", function () {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (position) {
            let latitude = position.coords.latitude;
            let longitude = position.coords.longitude;
            document.getElementById("location").value = `Lat: ${latitude}, Lng: ${longitude}`;
        }, function (error) {
            alert("We could't cget your location. Activate your GPS!");
        });
    } else {
        alert("Your browser does not support this feature.");
    }
});
document.getElementById("submitOrder").addEventListener("click", function () {
    document.getElementById("orderModal").style.display = "none";

    let successMessage = document.getElementById("successMessage");
    successMessage.style.display = "block";

    setTimeout(function () {
        successMessage.style.display = "none";
    }, 3000);
});


