function showMessage(text, isError) {
    const message = document.querySelector("#acknowledgment");
    message.textContent = text;
    message.className = isError ? "text-danger" : "text-success";
}

function clearErrors() {
    document.querySelectorAll("[id^='error_']").forEach(box => {
        box.textContent = "";
    });

    document.querySelectorAll("#adminForm .form-control, #adminForm .form-select")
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

async function addAdmin(event) {
    event.preventDefault();

    clearErrors();
    showMessage("", false);

    const payload = {
        first_name: document.querySelector("#first_name").value.trim(),
        last_name: document.querySelector("#last_name").value.trim(),
        email: document.querySelector("#email").value.trim(),
        password: document.querySelector("#password").value,
        status: document.querySelector("#status").value
    };

    try {
        const response = await fetch("controllers/addAdmin.php", {
            method: "POST",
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

        showMessage("Admin Information Added", false);

        document.querySelector("#adminForm").reset();
        clearErrors();

    } catch (error) {
        console.error(error);
        showMessage("Could not add admin.", true);
    }
}

const adminForm = document.querySelector("#adminForm");

if (adminForm) {
    adminForm.addEventListener("submit", addAdmin);
}
