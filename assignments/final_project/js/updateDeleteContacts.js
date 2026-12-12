function showMessage(text, isError) {
    const message = document.querySelector("#listMessage");
    if (!message) return;

    message.textContent = text;
    message.className = isError ? "text-danger" : "text-success";
}

function createInput(name, value) {
    const td = document.createElement("td");
    const input = document.createElement("input");

    input.type = "text";
    input.name = name;
    input.value = value ?? "";
    input.className = "form-control";

    td.append(input);
    return td;
}

function createButton(label, className, color) {
    const td = document.createElement("td");
    const button = document.createElement("button");

    button.type = "button";
    button.textContent = label;
    button.className = "btn btn-sm " + color + " " + className;

    td.append(button);
    return td;
}

function renderContacts(contacts) {
    const tbody = document.querySelector("#contactsTableBody");
    const panel = document.querySelector("#contactsPanel");

    tbody.innerHTML = "";

    if (!contacts || contacts.length === 0) {
        showMessage("There are no records to display", false);
        panel.classList.add("d-none");
        return;
    }

    panel.classList.remove("d-none");

    contacts.forEach(contact => {
        const tr = document.createElement("tr");
        tr.dataset.id = contact.id;

        tr.append(createInput("first_name", contact.first_name));
        tr.append(createInput("last_name", contact.last_name));
        tr.append(createInput("address", contact.address));
        tr.append(createInput("city", contact.city));
        tr.append(createInput("state", contact.state));
        tr.append(createInput("zip_code", contact.zip_code));
        tr.append(createInput("phone", contact.phone));
        tr.append(createInput("email", contact.email));

        tr.append(createButton("Update", "update-btn", "btn-primary"));
        tr.append(createButton("Delete", "delete-btn", "btn-danger"));

        tbody.append(tr);
    });
}

async function loadContacts() {
    showMessage("Loading contacts...", false);

    try {
        const response = await fetch("controllers/listContacts.php");

        if (!response.ok) throw new Error("Network error");

        const data = await response.json();

        if (data.error) {
            showMessage(data.message, true);
            return;
        }

        renderContacts(data.contacts);

        if (data.contacts.length > 0) {
            showMessage("", false);
        }

    } catch (error) {
        console.error(error);
        showMessage("Could not load contacts.", true);
    }
}

async function updateContact(tr) {
    const payload = {
        id: tr.dataset.id,
        first_name: tr.querySelector("[name='first_name']").value.trim(),
        last_name: tr.querySelector("[name='last_name']").value.trim(),
        address: tr.querySelector("[name='address']").value.trim(),
        city: tr.querySelector("[name='city']").value.trim(),
        state: tr.querySelector("[name='state']").value.trim(),
        zip_code: tr.querySelector("[name='zip_code']").value.trim(),
        phone: tr.querySelector("[name='phone']").value.trim(),
        email: tr.querySelector("[name='email']").value.trim()
    };

    try {
        const response = await fetch("controllers/updateContact.php", {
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
            return;
        }

        await loadContacts();
        showMessage(data.message, false);

    } catch (error) {
        console.error(error);
        showMessage("Could not update contact.", true);
    }
}

async function deleteContact(tr) {
    if (!confirm("Are you sure you want to delete this contact?")) {
        return;
    }

    const payload = {
        id: tr.dataset.id
    };

    try {
        const response = await fetch("controllers/deleteContact.php", {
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
            return;
        }

        await loadContacts();
        showMessage(data.message, false);

    } catch (error) {
        console.error(error);
        showMessage("Could not delete contact.", true);
    }
}

const contactsTableBody = document.querySelector("#contactsTableBody");

if (contactsTableBody) {
    contactsTableBody.addEventListener("click", function(event) {
        const button = event.target;
        const tr = button.closest("tr");

        if (!tr) return;

        if (button.classList.contains("update-btn")) {
            updateContact(tr);
        }

        if (button.classList.contains("delete-btn")) {
            deleteContact(tr);
        }
    });

    loadContacts();
}
