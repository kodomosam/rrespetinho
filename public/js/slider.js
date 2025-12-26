document.addEventListener("DOMContentLoaded", function () {

    let imagens = [
        "images/slider-1.png",
        "images/slider-2.png",
        "images/slider-3.png"
    ];

    let index = 0;
    let img = document.getElementById("slider-img");

    if (!img) return;

    setInterval(function () {
        index = (index + 1) % imagens.length;
        img.src = imagens[index];
    }, 3000);

});
