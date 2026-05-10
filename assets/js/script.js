// Live search للسيارات في صفحة home.php
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("carSearch");
    if(!searchInput) return;

    searchInput.addEventListener("keyup", function() {
        const filter = searchInput.value.toLowerCase();
        const cars = document.querySelectorAll(".car-card");
        cars.forEach(car => {
            const name = car.querySelector("h4").textContent.toLowerCase();
            if(name.includes(filter)){
                car.style.display = "";
            } else {
                car.style.display = "none";
            }
        });
    });
});
