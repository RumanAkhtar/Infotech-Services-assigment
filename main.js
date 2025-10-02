document.addEventListener("DOMContentLoaded", () => {
  const contactForm = document.getElementById("contactForm");
  const alertBox = document.getElementById("formAlert");

  if (!contactForm) return;

  contactForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    // Reset alerts
    alertBox.innerHTML = "";

    // Show loading feedback
    alertBox.innerHTML = `<div class="alert alert-info">⏳ Sending your message...</div>`;

    try {
      const formData = new FormData(this);

      // Detect correct backend URL
      let url = this.getAttribute("action") || "backend/contact_process.php";

      // If running from file:// or Live Server, force absolute localhost URL
      if (url.startsWith("backend")) {
        url = window.location.origin.includes("http")
          ? `${window.location.origin}/Infotech-Services-assigment/${url}`
          : `http://localhost/Infotech-Services-assigment/${url}`;
      }

      const response = await fetch(url, {
        method: "POST",
        body: formData,
      });

      if (!response.ok) {
        throw new Error(`Server error: ${response.status}`);
      }

      const data = await response.json();

      if (data.status === "success") {
        alertBox.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
        this.reset();

        // Auto-hide alert after 3s
        setTimeout(() => (alertBox.innerHTML = ""), 3000);

        // Optional: auto-close modal after success
        const modal = bootstrap.Modal.getInstance(document.getElementById("contactModal"));
        if (modal) modal.hide();
      } else {
        alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
      }
    } catch (err) {
      console.error("Form submission error:", err);
      alertBox.innerHTML = `<div class="alert alert-danger">❌ Something went wrong. Please try again.</div>`;
    }
  });
});
