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
    input.value = value;
    input.className = "form-control";

    td.append(input);
    return td;
}

function createStatusSelect(value) {
    const td = document.createElement("td");
    const select = document.createElement("select");

    select.name = "status";
    select.className = "form-select";

    ["staff", "admin"].forEach(status => {
        const option = document.createElement("option");
        option.value = status;
        option.textContent = status;
        if (status === value) option.selected = true;
        select.append(option);
    });

    td.append(select);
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

function renderAdmins(admins) {
    const tbody = document.querySelector("#adminsTableBody");
    const panel = document.querySelector("#adminsPanel");

    tbody.innerHTML = "";

    if (!admins || admins.length === 0) {
        showMessage("There are no records to display", false);
        panel.classList.add("d-none");
        return;
    }

    panel.classList.remove("d-none");

    admins.forEach(admin => {
        const tr = document.createElement("tr");
        tr.dataset.id = admin.id;

        tr.append(createInput("first_name", admin.first_name));
        tr.append(createInput("last_name", admin.last_name));
        tr.append(createInput("email", admin.email));
        tr.append(createStatusSelect(admin.status));
        tr.append(createButton("Update", "update-btn", "btn-primary"));
        tr.append(createButton("Delete", "delete-btn", "btn-danger"));

        tbody.append(tr);
    });
}

async function loadAdmins() {
    showMessage("Loading admins...", false);

    try {
        const response = await fetch("controllers/listAdmins.php");

        if (!response.ok) throw new Error("Network error");

        const data = await response.json();

        if (data.error) {
            showMessage(data.message, true);
            return;
        }

        renderAdmins(data.admins);
        if (data.admins.length > 0) {
            showMessage("", false);
        }

    } catch (error) {
        console.error(error);
        showMessage("Could not load admins.", true);
    }
}

async function updateAdmin(tr) {
    const payload = {
        id: tr.dataset.id,
        first_name: tr.querySelector("[name='first_name']").value.trim(),
        last_name: tr.querySelector("[name='last_name']").value.trim(),
        email: tr.querySelector("[name='email']").value.trim(),
        status: tr.querySelector("[name='status']").value
    };

    try {
        const response = await fetch("controllers/updateAdmin.php", {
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

        await loadAdmins();
        showMessage(data.message, false);

    } catch (error) {
        console.error(error);
        showMessage("Could not update admin.", true);
    }
}

async function deleteAdmin(tr) {
    if (!confirm("Are you sure you want to delete this account?")) {
        return;
    }

    const payload = {
        id: tr.dataset.id
    };

    try {
        const response = await fetch("controllers/deleteAdmin.php", {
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

        await loadAdmins();
        showMessage(data.message, false);

    } catch (error) {
        console.error(error);
        showMessage("Could not delete admin.", true);
    }
}

const adminsTableBody = document.querySelector("#adminsTableBody");

if (adminsTableBody) {
    adminsTableBody.addEventListener("click", function(event) {
        const button = event.target;
        const tr = button.closest("tr");

        if (!tr) return;

        if (button.classList.contains("update-btn")) {
            updateAdmin(tr);
        }

        if (button.classList.contains("delete-btn")) {
            deleteAdmin(tr);
        }
    });

    loadAdmins();
}
