document.addEventListener("DOMContentLoaded", function() {
  const form = document.querySelector("form");
  const email = form.querySelector("input[name='email']");
  const phone = form.querySelector("input[name='phone']");

  const togglePassword = document.querySelector("#togglePassword");
  const password = document.querySelector("#password");
  const icon = togglePassword.querySelector("i");

  togglePassword.addEventListener("click", () => {
    const type = password.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);
    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
  });

  form.addEventListener("submit", function(e) {
    if (!email.value.endsWith(".com")) {
      alert("Email must end with .com");
      e.preventDefault();
      return;
    }

    const phonePattern = /^[0-9]+$/;
    if (!phonePattern.test(phone.value)) {
      alert("Phone number must contain numbers only");
      e.preventDefault();
      return;
    }

    const inputs = form.querySelectorAll("input[required]");
    for (let input of inputs) {
      if (input.value.trim() === "") {
        alert("Please fill out all required fields");
        e.preventDefault();
        return;
      }
    }
  });
});
