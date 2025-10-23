document.addEventListener("DOMContentLoaded", function() {
  const form = document.querySelector("form");
  const email = form.querySelector("input[name='email']");
  const phone = form.querySelector("input[name='phone']");
  const picture = form.querySelector("input[name='profile']");
  const preview = document.getElementById("profilePreview");

  form.addEventListener("submit", function(e) {
    // Email must end with .com
    if (!email.value.endsWith(".com")) {
      alert("Email must end with .com");
      e.preventDefault();
      return;
    }

    // Phone must be numbers only
    const phonePattern = /^[0-9]+$/;
    if (!phonePattern.test(phone.value)) {
      alert("Phone number must contain numbers only");
      e.preventDefault();
      return;
    }

    // All fields must be filled
    const inputs = form.querySelectorAll("input[required]");
    for (let input of inputs) {
      if (input.value.trim() === "") {
        alert("Please fill out all required fields");
        e.preventDefault();
        return;
      }
    }
  });

  // Profile picture preview
  if (picture) {
    picture.addEventListener("change", function() {
      const file = picture.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = "block";
        };
        reader.readAsDataURL(file);
      }
    });
  }
});