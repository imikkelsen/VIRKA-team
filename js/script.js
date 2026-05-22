document.addEventListener("DOMContentLoaded", function () {
    const thumbs = document.querySelectorAll(".team-thumb");

    thumbs.forEach(function (thumb) {
        thumb.addEventListener("mouseenter", updateProfile);
        thumb.addEventListener("click", updateProfile);

        function updateProfile() {
            const mainImage = document.getElementById("mainImage");
            const mainName = document.getElementById("mainName");
            const mainRole = document.getElementById("mainRole");
            const mainPhone = document.getElementById("mainPhone");
            const mainEmail = document.getElementById("mainEmail");

            mainImage.src = thumb.dataset.image;
            mainImage.alt = thumb.dataset.name;

            mainName.textContent = thumb.dataset.name;
            mainRole.textContent = thumb.dataset.role;
            mainPhone.textContent = thumb.dataset.phone;

            mainEmail.textContent = thumb.dataset.email;
            mainEmail.href = "mailto:" + thumb.dataset.email;

            thumbs.forEach(function (item) {
                item.classList.remove("active");
            });

            thumb.classList.add("active");
        }
    });
});