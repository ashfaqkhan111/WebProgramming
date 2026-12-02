function initNavToggle() {
    const toggleBtn = document.getElementById("nav-toggle-btn");
    const nav = document.querySelector("header nav");

    if (!toggleBtn || !nav) return;

    toggleBtn.addEventListener("click", function () {
        nav.classList.toggle("nav-open");
    });
}

function initBookFormValidation() {
    const form = document.getElementById("form-plus") || document.getElementById("form-add");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        let valid = true;

        const title = form.querySelector("[name='title']");
        const author = form.querySelector("[name='author']");
        const stock = form.querySelector("[name='stock']");
        const year = form.querySelector("[name='year']");

        if (title && title.value.trim() === "") {
            showError(title, "This field is required.");
            valid = false;
        } else {
            deleteError(title);
        }

        if (author && author.value.trim() === "") {
            showError(author, "This field is required.");
            valid = false;
        } else {
            deleteError(author);
        }

        if (stock && stock.value.trim() === "") {
            showError(stock, "This field is required.");
            valid = false;
        } else if (stock && Number(stock.value) < 0) {
            showError(stock, "Stock cannot be negative.");
            valid = false;
        } else {
            deleteError(stock);
        }

        if (year) {
            const value = parseInt(year.value, 10);
            if (isNaN(value) || value < 1900 || value > 2026) {
                showError(year, "Year must be between 1900 and 2026.");
                valid = false;
            } else {
                deleteError(year);
            }
        }

        if (!valid) {
            e.preventDefault();
        }
    });
}

function showError(input, message) {
    deleteError(input);

    const span = document.createElement("span");
    span.className = "error-message";
    span.textContent = message;

    input.insertAdjacentElement("afterend", span);
}

function deleteError(input) {
    if (!input) return;

    const nextElement = input.nextElementSibling;
    if (nextElement && nextElement.classList.contains("error-message")) {
        nextElement.remove();
    }
}

function initHapusConfirm() {
    document.addEventListener("submit", function (e) {
        const form = e.target;

        if (!form.classList.contains("form-hapus")) {
            return;
        }

        const row = form.closest("tr");
        const name = row
            ? (row.querySelector("td")?.textContent || "this data")
            : "this data";

        const sure = confirm('Sure wants to delete "' + name.trim() + '"?');

        if (!sure) {
            e.preventDefault();
        }
    });
}

document.addEventListener("DOMContentLoaded", function () {
    initNavToggle();
    initBookFormValidation();
    initHapusConfirm();
});
