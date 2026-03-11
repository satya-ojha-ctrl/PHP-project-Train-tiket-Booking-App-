(function () {
  // Determine which modal to load based on the URL
  let modalFile = window.location.pathname.includes("railwayautority") ? "adminLogin.html" : "model.html";

  // Fetch the appropriate modal HTML
  fetch(modalFile)
    .then(response => response.text())
    .then(html => {
      let container = document.getElementById("modalContainer");
      if (!container) {
        container = document.createElement("div");
        container.id = "modalContainer";
        document.body.appendChild(container);
      }
      container.innerHTML = html;

      // Load the common script
      let script = document.createElement("script");
      script.src = "script.js";
      document.body.appendChild(script);
    })
    .catch(error => console.error("Error loading modal:", error));
})();

// Handle modal opening when login button is clicked
document.addEventListener("DOMContentLoaded", function () {
  const loginTrigger = document.querySelector(".login");
  if (loginTrigger) {
    loginTrigger.addEventListener("click", function () {
      showModal(); // Ensure showModal() function is present in script.js
    });
  }
});
