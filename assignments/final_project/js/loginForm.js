const loginForm = document.querySelector("#loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", async function(event) {

        event.preventDefault();

        const errorMessage = document.querySelector("#error");
        errorMessage.textContent = "";

        const payload = {
            email: document.querySelector("#email").value.trim(),
            password: document.querySelector("#password").value
        };

        try {
            const response = await fetch("controllers/loginProc.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(payload)
            });

            if (!response.ok) throw new Error("Network error");

            const data = await response.json();

            if (data.error) {
                errorMessage.textContent = data.message;
                return;
            }

            // Login successful. PHP has established the session.
            window.location.href = "index.php?page=welcome";

        } catch (error) {
            console.error(error);
            errorMessage.textContent = "Unable to log in. Please try again.";
        }
    });
}
