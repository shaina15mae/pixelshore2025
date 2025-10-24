const toggleBtns = document.querySelectorAll(".toggle-btn");
const adminIndicator = document.querySelector(".admin-indicator");
const passwordInput = document.getElementById("password");
const passwordToggle = document.getElementById("passwordToggle");
const loginForm = document.getElementById("loginForm");
const signupForm = document.getElementById("signupForm");
const loginBtn = document.getElementById("loginBtn");
const signupBtn = document.getElementById("signupBtn");
const messageDiv = document.getElementById("message");
const loginSection = document.querySelector(".login-section");
const signupSection = document.getElementById("signupSection");
const backToLogin = document.getElementById("backToLogin");
const signupPasswordToggle = document.getElementById("signupPasswordToggle");
const confirmPasswordToggle = document.getElementById("confirmPasswordToggle");
const signupPassword = document.getElementById("signupPassword");
const confirmPassword = document.getElementById("confirmPassword");
const passwordStrength = document.getElementById("passwordStrength");
const signupLink = document.getElementById("signupLink");
const signupLinkContainer = document.querySelector(".signup-link");

let currentUserType = "user";
let passwordViewTimers = new Map();
let lastLetterTimers = new Map();

toggleBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    toggleBtns.forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    currentUserType = btn.dataset.type;
    if (currentUserType === "admin") {
      adminIndicator.classList.add("show");
    } else {
      adminIndicator.classList.remove("show");
    }
    clearMessage();
  });
});

function setupPasswordToggle(input, toggleBtn) {
  toggleBtn.addEventListener("click", () => {
    const inputId = input.id;
    if (passwordViewTimers.has(inputId)) {
      clearTimeout(passwordViewTimers.get(inputId));
      passwordViewTimers.delete(inputId);
    }
    if (input.type === "password") {
      input.type = "text";
      toggleBtn.textContent = "◯";
      toggleBtn.classList.add("viewing");
      const timer = setTimeout(() => {
        input.type = "password";
        toggleBtn.textContent = "◉";
        toggleBtn.classList.remove("viewing");
        passwordViewTimers.delete(inputId);
      }, 3000);
      passwordViewTimers.set(inputId, timer);
    } else {
      input.type = "password";
      toggleBtn.textContent = "◉";
      toggleBtn.classList.remove("viewing");
    }
  });
}

document.querySelectorAll(".password-toggle").forEach((btn) => {
  if (btn.textContent.includes("◉")) {
    btn.innerHTML = '<i class="fa-solid fa-eye"></i>';
  } else if (btn.textContent.includes("◯")) {
    btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
  }
  const observer = new MutationObserver(() => {
    if (btn.textContent.includes("◉")) {
      btn.innerHTML = '<i class="fa-solid fa-eye"></i>';
    } else if (btn.textContent.includes("◯")) {
      btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
    }
  });
  observer.observe(btn, {
    childList: true,
    characterData: true,
    subtree: true,
  });
});

function setupLastLetterVisibility(input) {
  let originalValue = "";
  let maskedValue = "";
  input.addEventListener("input", (e) => {
    const inputId = input.id;
    const currentValue = e.target.value;
    if (lastLetterTimers.has(inputId)) {
      clearTimeout(lastLetterTimers.get(inputId));
    }
    if (
      input.type === "password" &&
      currentValue.length > originalValue.length
    ) {
      const newChar = currentValue[currentValue.length - 1];
      maskedValue = "•".repeat(currentValue.length - 1) + newChar;
      const originalType = input.type;
      input.type = "text";
      input.value = maskedValue;
      const timer = setTimeout(() => {
        if (input.type === "text" && input.value === maskedValue) {
          input.value = "•".repeat(currentValue.length);
        }
        lastLetterTimers.delete(inputId);
      }, 10000);
      lastLetterTimers.set(inputId, timer);
      setTimeout(() => {
        if (originalType === "password" && !passwordViewTimers.has(inputId)) {
          input.type = "password";
          input.value = currentValue;
        }
      }, 100);
    }
    originalValue = currentValue;
  });
}

setupPasswordToggle(passwordInput, passwordToggle);
setupPasswordToggle(signupPassword, signupPasswordToggle);
setupPasswordToggle(confirmPassword, confirmPasswordToggle);

setupLastLetterVisibility(passwordInput);
setupLastLetterVisibility(signupPassword);
setupLastLetterVisibility(confirmPassword);

signupLink.addEventListener("click", (e) => {
  e.preventDefault();
  showSignupForm();
});

backToLogin.addEventListener("click", (e) => {
  e.preventDefault();
  showLoginForm();
});

function showSignupForm() {
  loginSection.classList.remove("active");
  setTimeout(() => {
    loginSection.style.display = "none";
    signupSection.style.display = "block";
    signupLinkContainer.style.display = "none";
    setTimeout(() => {
      signupSection.classList.add("active");
    }, 50);
  }, 300);
  clearMessage();
}

function showLoginForm() {
  signupSection.classList.remove("active");
  setTimeout(() => {
    signupSection.style.display = "none";
    loginSection.style.display = "block";
    signupLinkContainer.style.display = "block";
    setTimeout(() => {
      loginSection.classList.add("active");
    }, 50);
  }, 300);
  clearMessage();
}

signupPassword.addEventListener("input", (e) => {
  const password = e.target.value;
  checkPasswordStrength(password);
});

function checkPasswordStrength(password) {
  const strengthIndicator = passwordStrength;
  const strengthText = strengthIndicator.querySelector(
    ".password-strength-text"
  );
  if (password.length === 0) {
    strengthIndicator.classList.remove("show", "weak", "medium", "strong");
    return;
  }
  strengthIndicator.classList.add("show");
  let score = 0;
  if (password.length >= 8) score++;
  if (/[A-Z]/.test(password)) score++;
  if (/[a-z]/.test(password)) score++;
  if (/[0-9]/.test(password)) score++;
  if (/[^A-Za-z0-9]/.test(password)) score++;
  strengthIndicator.classList.remove("weak", "medium", "strong");
  if (score < 3) {
    strengthIndicator.classList.add("weak");
    strengthText.textContent = "Weak password";
  } else if (score < 5) {
    strengthIndicator.classList.add("medium");
    strengthText.textContent = "Medium password";
  } else {
    strengthIndicator.classList.add("strong");
    strengthText.textContent = "Strong password";
  }
}

signupForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const email = document.getElementById("signupEmail").value.trim();
  const password = signupPassword.value;
  const confirmPass = confirmPassword.value;
  const phone = document.getElementById("signupPhone").value.trim();
  if (!email || !password || !confirmPass || !phone) {
    showMessage("Please fill in all fields", "error");
    return;
  }
  if (password !== confirmPass) {
    showMessage("Passwords do not match", "error");
    return;
  }
  if (password.length < 8) {
    showMessage("Password must be at least 8 characters long", "error");
    return;
  }
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    showMessage("Please enter a valid email address", "error");
    return;
  }
  const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
  if (!phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ""))) {
    showMessage("Please enter a valid phone number", "error");
    return;
  }
  signupBtn.classList.add("loading");
  signupBtn.textContent = "Creating Account...";
  try {
    await simulateSignup(email, password, phone);
  } catch (error) {
    showMessage(error.message, "error");
  } finally {
    signupBtn.classList.remove("loading");
    signupBtn.textContent = "Create Account";
  }
});

async function simulateSignup(email, password, phone) {
  return new Promise((resolve, reject) => {
    setTimeout(() => {
      if (email.toLowerCase() === "demo@example.com") {
        reject(new Error("Email already exists"));
        return;
      }
      showMessage(
        "Account created successfully! Please check your email for verification.",
        "success"
      );
      const userData = {
        email: email,
        phone: phone,
        registrationTime: new Date().toISOString(),
      };
      console.log("Account created:", userData);
      setTimeout(() => {
        showLoginForm();
        showMessage("You can now log in with your credentials", "success");
      }, 2000);
      resolve();
    }, 1500);
  });
}

loginForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value;

  if (!email || !password) {
    showMessage("Please fill in all fields", "error");
    return;
  }

  loginBtn.classList.add("loading");
  loginBtn.textContent = "Signing In...";

  try {
    await handleLogin(email, password);
  } catch (error) {
    showMessage(error.message, "error");
  } finally {
    loginBtn.classList.remove("loading");
    loginBtn.textContent = "Log In";
  }
});

async function handleLogin(email, password) {
  return new Promise((resolve, reject) => {
    $.ajax({
      url: "login_process.php",
      type: "POST",
      data: { email: email, password: password },
      success: function (response) {
        if (response.includes("✅")) {
          showMessage("Login successful! Redirecting...", "success");
          setTimeout(() => {
            // redirect to Landing Page
            window.location.href = "/PixelPart5/pixelShore.php";
          }, 1500);
          resolve();
        } else {
          reject(new Error(response));
        }
      },
      error: function () {
        reject(new Error("❌ An error occurred while logging in."));
      },
    });
  });
}

function showMessage(text, type) {
  messageDiv.textContent = text;
  messageDiv.className = `message ${type} show`;
  if (type === "error") {
    setTimeout(clearMessage, 5000);
  }
}

function clearMessage() {
  messageDiv.classList.remove("show");
  setTimeout(() => {
    messageDiv.textContent = "";
    messageDiv.className = "message";
  }, 300);
}

document.getElementById("forgotPasswordLink").addEventListener("click", (e) => {
  e.preventDefault();
  showMessage(
    "Forgot Password: A password reset link will be sent to your registered email address. Please check your inbox and spam folder.",
    "success"
  );
});

console.log("Demo Credentials:");
console.log("User Login - Username: demo, Password: demo123");
console.log("Admin Login - Username: admin, Password: admin123");

// Modal System
const modalOverlay = document.getElementById("modalOverlay");
const modalTitle = document.getElementById("modalTitle");
const modalText = document.getElementById("modalText");
const closeModal = document.getElementById("closeModal");

function openModal(title, content) {
  modalTitle.textContent = title;
  modalText.textContent = content;
  modalOverlay.classList.add("show");
}

closeModal.addEventListener("click", () => {
  modalOverlay.classList.remove("show");
});

modalOverlay.addEventListener("click", (e) => {
  if (e.target === modalOverlay) {
    modalOverlay.classList.remove("show");
  }
});

document.getElementById("privacyPolicyLink").addEventListener("click", (e) => {
  e.preventDefault();
  const privacyContent = `
• We collect only necessary information to provide our services
• Your personal data is encrypted and stored securely
• We never share your information with third parties without consent
• You can request data deletion at any time
• We use cookies to improve your experience
• All data transfers are protected with SSL encryption
• Regular security audits ensure your data protection

For the complete Privacy Policy, please contact our support team.
  `;
  openModal("Privacy Policy", privacyContent);
});

document.getElementById("termsLink").addEventListener("click", (e) => {
  e.preventDefault();
  const termsContent = `
• By using our service, you agree to these terms
• Users must be 18+ years old or have parental consent
• Prohibited: illegal activities, spam, harassment
• We reserve the right to suspend accounts for violations
• Service availability is not guaranteed 100%
• Users are responsible for account security
• Content uploaded must not violate copyright laws
• We may update terms with 30 days notice

For complete Terms of Service, please contact our support team.
  `;
  openModal("Terms of Service", termsContent);
});

//Use jQuery AJAX (No Page Reload)
$(document).ready(function () {
  $("#signupForm").on("submit", function (e) {
    e.preventDefault();

    $.ajax({
      url: "signup_process.php",
      type: "POST",
      data: $(this).serialize(),
      success: function (response) {
        alert(response);
        if (response.includes("✅")) {
          $("#signupForm")[0].reset();
        }
      },
      error: function () {
        alert("❌ An error occurred. Please try again.");
      },
    });
  });
});
