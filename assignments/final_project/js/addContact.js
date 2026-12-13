function showMessage(text, isError) {
    const message = document.querySelector("#acknowledgment");
    message.textContent = text;
    message.className = isError ? "text-danger" : "text-success";
}

function clearErrors() {
    document.querySelectorAll("[id^='error_']").forEach(box => {
        box.textContent = "";
    });

    document.querySelectorAll("#contactForm .form-control, #contactForm .form-select")
        .forEach(field => field.classList.remove("is-invalid"));
}

function showErrors(errors) {
    clearErrors();

    if (!errors) return;

    for (const field in errors) {
        const box = document.querySelector("#error_" + field);
        const input = document.querySelector("#" + field);

        if (box) box.textContent = errors[field];
        if (input) input.classList.add("is-invalid");
    }
}

async function addContact(event) {
    event.preventDefault();

    clearErrors();
    showMessage("", false);

    const payload = {
        first_name: document.querySelector("#first_name").value.trim(),
        last_name: document.querySelector("#last_name").value.trim(),
        address: document.querySelector("#address").value.trim(),
        city: document.querySelector("#city").value.trim(),
        state: document.querySelector("#state").value,
        zip_code: document.querySelector("#zip_code").value.trim(),
        phone: document.querySelector("#phone").value.trim(),
        email: document.querySelector("#email").value.trim()
    };

    try {
        const response = await fetch("controllers/addContact.php", {
            method: "POST",
             credentials: "same-origin",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        });

        if (!response.ok) throw new Error("Network error");

        const data = await response.json();

        if (data.error) {
            showMessage(data.message, true);
            showErrors(data.errors);
            return;
        }

        showMessage("Contact Information Added", false);

        document.querySelector("#contactForm").reset();
        clearErrors();

    } catch (error) {
        console.error(error);
        showMessage("Could not add contact.", true);
    }
}

const contactForm = document.querySelector("#contactForm");

if (contactForm) {
    contactForm.addEventListener("submit", addContact);
}
