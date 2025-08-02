// Wait for DOM to load
document.addEventListener("DOMContentLoaded", () => {
    const loginForm = document.querySelector(".login-form");
    const pageTitle = document.querySelector("h2")?.textContent.toLowerCase();
    const alert_form = document.querySelector(".alert_form");
  
    if (!loginForm || !pageTitle) return;
  
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault(); // Prevent default form submission
  
      // Collect form inputs
      const inputs = loginForm.querySelectorAll("input");
      const emailInput = loginForm.querySelector('input[type="email"]');
      const passwordInput = loginForm.querySelector('input[type="password"]');
  
      // Basic empty field check
      for (const input of inputs) {
        if (!input.value.trim()) {
          // alert("Please fill out all fields.");
          alert_form.classList.remove("hide");
          alert_form.classList.add("alert_form_faily")
          alert_form.innerHTML = "<p>Please fill out all fields.</p>"
          input.focus();
          return;
        }
      }
  
      // Email format validation
      if (!validateEmail(emailInput.value)) {
        // alert("Please enter a valid email address.");
        alert_form.classList.remove("hide");
        alert_form.classList.add("alert_form_faily")
        alert_form.innerHTML = "<p>Please enter a valid email address</p>"
        emailInput.focus();
        return;
      }
  
      // Page-specific validations
      if (pageTitle.includes("sign up")) {
        const password = inputs[2].value;
        const confirmPassword = inputs[3].value;
  
        if (password.length < 6) {
          alert("Password must be at least 6 characters.");
          inputs[2].focus();
          return;
        }
  
        if (password !== confirmPassword) {
          alert("Passwords do not match.");
          inputs[3].focus();
          return;
        }
  
        alert("Sign up successful!");
        loginForm.submit(); 
      }
  
      else if (pageTitle.includes("sign in")) {
        if (passwordInput.value.length < 6) {
          alert("Password must be at least 6 characters.");
          passwordInput.focus();
          return;
        }
  
        // alert("Login successful!");

        

        alert_form.classList.remove("hide");
        alert_form.classList.add("alert_form_success");
        alert_form.innerHTML = "<p>Sign up successful</p>"

      

        setInterval(() => {
          loginForm.submit();
        }, 1000);

        
      }
  
      else if (pageTitle.includes("forgot")) {
        alert("If this email exists, a reset link will be sent.");
        loginForm.submit();
      }
    });
  
    function validateEmail(email) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
  });
  