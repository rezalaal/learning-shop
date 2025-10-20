import './bootstrap';

let heroImgElements = document.querySelectorAll(".hero-img")

document.addEventListener("DOMContentLoaded", () => {
    heroImgElements.forEach((img, i) => {
        if (i != 0) {
            img.classList.add("hidden")
            localStorage.setItem('currentHeroImageId', 0)
        }
    })
})

setInterval(() => {
    
    heroImgElements = document.querySelectorAll(".hero-img")
    let imageNumber = Number(localStorage.getItem("currentHeroImageId"))
    heroImgElements[imageNumber].classList.remove("moveIn")
    heroImgElements[imageNumber].classList.add("moveOut", "hidden")
    
    let current =  imageNumber + 1

    if (current > heroImgElements.length - 1) {
        current = 0
    }

    localStorage.setItem("currentHeroImageId", current)

    heroImgElements[current].classList.remove("hidden", "moveOut")
    heroImgElements[current].classList.add("moveIn")
}, 4000)