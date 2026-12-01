// ---------- MENU FILTER AND SEARCH ----------
var currentCategory = "All";

// runs when a category button is clicked
function filterMenu(category, button) {
    currentCategory = category;

    // highlight the clicked button
    var buttons = document.querySelectorAll(".filters button");
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].classList.remove("active");
    }
    button.classList.add("active");

    searchMenu();
}

// shows only the food that matches the category and the search word
function searchMenu() {
    var word = document.getElementById("searchBox").value.toLowerCase();
    var sections = document.querySelectorAll(".menu-section");
    var total = 0;

    for (var s = 0; s < sections.length; s++) {
        var items = sections[s].querySelectorAll(".menu-item");
        var shown = 0;

        for (var i = 0; i < items.length; i++) {
            var name = items[i].querySelector("h4").textContent.toLowerCase();
            var category = items[i].getAttribute("data-category");

            var rightCategory = (currentCategory == "All" || category == currentCategory);
            var rightName = name.indexOf(word) > -1;

            if (rightCategory && rightName) {
                items[i].style.display = "block";
                shown++;
            } else {
                items[i].style.display = "none";
            }
        }

        // hide the heading if the section has nothing to show
        sections[s].style.display = shown > 0 ? "block" : "none";
        total = total + shown;
    }

    document.getElementById("noResult").style.display = total == 0 ? "block" : "none";
}

// ---------- FORM VALIDATION ----------

// gets the value of an input without extra spaces
function getValue(id) {
    return document.getElementById(id).value.trim();
}

// simple email pattern: something@something.something
function isEmail(email) {
    return /^[^ @]+@[^ @]+\.[^ @]+$/.test(email);
}

// shows the errors, returns false if there are any
function showErrors(errors) {
    var box = document.getElementById("jsError");

    if (errors.length > 0) {
        box.innerHTML = errors.join("<br>");
        box.classList.remove("hidden");
        box.scrollIntoView();
        return false;
    }

    box.classList.add("hidden");
    return true;
}

function checkReservation() {
    var errors = [];
    var guests = getValue("guests");

    // today's date written as YYYY-MM-DD
    var now = new Date();
    var month = String(now.getMonth() + 1).padStart(2, "0");
    var day = String(now.getDate()).padStart(2, "0");
    var today = now.getFullYear() + "-" + month + "-" + day;

    if (getValue("customer_name") == "") {
        errors.push("Please enter your full name.");
    }
    if (!isEmail(getValue("email"))) {
        errors.push("Please enter a valid email address.");
    }
    if (!/^[0-9+ ]{7,20}$/.test(getValue("phone"))) {
        errors.push("Please enter a valid phone number.");
    }
    if (getValue("reservation_date") == "" || getValue("reservation_date") < today) {
        errors.push("Please choose today or a future date.");
    }
    if (getValue("reservation_time") == "") {
        errors.push("Please choose a time.");
    }
    if (guests < 1 || guests > 20) {
        errors.push("Number of guests must be between 1 and 20.");
    }

    return showErrors(errors);
}

function checkContact() {
    var errors = [];

    if (getValue("customer_name") == "") {
        errors.push("Please enter your name.");
    }
    if (!isEmail(getValue("email"))) {
        errors.push("Please enter a valid email address.");
    }
    if (getValue("subject") == "") {
        errors.push("Please enter a subject.");
    }
    if (getValue("message").length < 10) {
        errors.push("Your message must be at least 10 characters.");
    }

    return showErrors(errors);
}

// ---------- CHARACTER COUNTER (contact page) ----------
var messageBox = document.getElementById("message");

if (messageBox) {
    messageBox.addEventListener("input", function () {
        document.getElementById("counter").textContent = messageBox.value.length + " characters";
    });
}
