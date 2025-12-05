document.getElementById("loginForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const usuario = document.getElementById("loginUsername").value.trim();
    const contrasena = document.getElementById("loginPassword").value.trim();

    // Usuarios de prueba
    const usuarios = {
        "admin": "admin123",
        "usuario": "user123"
    };

    const roles = {
        "admin": "admin",
        "usuario": "usuario"
    };

    if (usuarios[usuario] && usuarios[usuario] === contrasena) {
        const rol = roles[usuario];

        // Guardamos el rol en sessionStorage
        sessionStorage.setItem("rol", rol);

        document.getElementById("loginMessage").textContent = `Sesión iniciada como ${rol}`;

        setTimeout(() => {
            document.getElementById("loginOverlay").style.display = "none";
            document.getElementById("mainPage").classList.remove("hidden");

            // Ajustar botones según rol
            if (rol === "usuario") {
                // Usuario solo ve productos → oculta botones de acción
                document.querySelectorAll(".producto button").forEach(btn => {
                    btn.style.display = "none";
                });
            } else {
                // Admin puede ver y usar botones
                document.querySelectorAll(".producto button").forEach(btn => {
                    btn.style.display = "block";
                });
            }
        }, 700);
    } else {
        document.getElementById("loginMessage").textContent = "Usuario o contraseña incorrecta";
    }
});
