let currentPhotoIndex = 0;
const images = [
    { src: "C:/xampp/htdocs/snapflix/src/SliderImages/slider1.png", caption: "The Garfield Movie" },
    { src: "../src/SliderImages/slider2.jpg", caption: "Deadpool & Wolverine" },
    { src: "../src/SliderImages/slider3.jpg", caption: "Sinhabahu" },
    { src: "../src/SliderImages/slider4.jpg", caption: "Kung Fu Panda 4" },
    { src: "../src/SliderImages/slider5.jpg", caption: "Civil War" }
];
const sliderImage = document.getElementById('slider-image');
const caption = document.getElementById('caption');

function changePhoto(step) {
    sliderImage.classList.remove('fade-in');
    caption.classList.remove('show-caption');

    currentPhotoIndex += step;

    if (currentPhotoIndex >= images.length) {
        currentPhotoIndex = 0;
    } else if (currentPhotoIndex < 0) {
        currentPhotoIndex = images.length - 1;
    }

    setTimeout(() => {
        sliderImage.src = images[currentPhotoIndex].src;
        caption.innerHTML = images[currentPhotoIndex].caption;

        sliderImage.classList.add('fade-in');
        caption.classList.add('show-caption');
    }, 500);
}

setInterval(() => {
    changePhoto(1);
}, 4000);