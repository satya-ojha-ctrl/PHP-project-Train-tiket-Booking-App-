let lastSeenTimestamp = localStorage.getItem("lastSeenLoginMessage") || 0;

let hasSeenLoginMessage = Date.now() - lastSeenTimestamp < 3000;

function openModal() {
  let modal = document.getElementById("modal");
  let modalBox = modal.querySelector(".modal-box");

  modal.style.display = "flex";
  setTimeout(() => {
    modalBox.classList.add("show");
  }, 10);
}

function flipForm() {
  document.getElementById("flipContainer").classList.toggle("flipped");
}
function closeModal() {
  let modal = document.getElementById("modal");
  let modalBox = modal.querySelector(".modal-box");
  document.getElementById("modalMessage").innerHTML = "";
  modalBox.classList.remove("show");
  setTimeout(() => {
    modal.style.display = "none";
  }, 300);
}

window.onclick = function (event) {
  var modal = document.getElementById("modal");
  console.log(event.target);
  if (event.target == modal) {
    closeModal();
  }
};
function closeModalByButton() {
  closeModal();
}
function showModal(message = "") {
  if (message) {
    document.getElementById("modalMessage").innerHTML = `<h3>${message}</h3>`;
    modalMessage.classList.add("vibrate");
    setTimeout(() => {
      modalMessage.classList.remove("vibrate");
    }, 1000);
    openModal();
  }
}
function checkLoginStatus() {
  if (!isUserLoggedIn) {
    if (!hasSeenLoginMessage) {
      showModal("Please sign in to book ticket");
      localStorage.setItem("lastSeenLoginMessage", Date.now());
    }
  } else {
  }
}

window.onload = function () {
  checkLoginStatus();
};

function openprofile() {
  let profilebox = document.getElementById("profile");

  profilebox.style.display = "flex";
  setTimeout(() => {
    profilebox.classList.add("open");
  }, 10);
}
document.addEventListener("DOMContentLoaded", function () {
  window.addEventListener("click", function (e) {
    const profileBox = document.getElementById("profile");
    const trigger = document.getElementById("profileLink");

    if (profileBox && profileBox.style.display === "flex") {
      if (
        !profileBox.contains(e.target) &&
        !(trigger && trigger.contains(e.target))
      ) {
        profileBox.classList.remove("open");

        setTimeout(() => {
          profileBox.style.display = "none";
        }, 50);
      }
    }
  });
});

// ✅ User Login Function with Console Logs
function userLogin(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);

  console.log("Attempting to login with data:", Object.fromEntries(formData.entries()));

  fetch("login.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      console.log("Login Response:", data);

      if (data.status === "success") {
        localStorage.setItem("isUserLoggedIn", "true"); // Set localStorage for user
        closeModal();
        alert("Login successful!");

        setTimeout(() => {
          location.reload();
        }, 350);
      } else {
        showModal(data.message);
      }
    })
    .catch((error) => {
      console.error("Error during login:", error);
      showModal("An error occurred during login.");
    });
}

// ✅ User Register Function with Console Logs
function userRegister(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);

  console.log("Attempting to register with data:", Object.fromEntries(formData.entries()));

  fetch("register.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      console.log("Registration Response:", data);

      if (data.status === "success") {
        localStorage.setItem("isUserLoggedIn", "true"); // Set localStorage for user
        localStorage.removeItem("lastSeenLoginMessage");
        closeModal();
        alert("Registration successful!");

        location.reload();
      } else {
        showModal(data.message);
      }
    })
    .catch((error) => {
      console.error("Error during registration:", error);
      showModal("An error occurred during registration.");
    });
}

function adminLogin(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);

  fetch("adminlogin.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.status === "success") {
        closeModal();

        setTimeout(() => {
          location.reload();
          alert("Admin login successful!");
        }, 350);
      } else {
        showModal(data.message);
      }
    })
    .catch(() => {
      showModal("An error occurred during admin login.");
    });
}

function adminRegister(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);

  fetch("adminregister.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.status === "success") {
        closeModal();
        localStorage.setItem("isAdminLoggedIn", "true");
        location.reload();
        alert("Admin registered successfully!");
      } else {
        showModal(data.message);
      }
    })
    .catch(() => {
      showModal("An error occurred during admin registration.");
    });
}
