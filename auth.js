// ================= TOGGLE PASSWORD =================
function togglePass(id){
    let input = document.getElementById(id);
    if(input){
        input.type = input.type === "password" ? "text" : "password";
    }
}

// ================= REGISTER VALIDATION =================
let reg = document.getElementById("registerForm");

if(reg){
    reg.addEventListener("submit", function(e){
        let p1 = document.getElementById("pass");
        let p2 = document.getElementById("confirmPass");
        
        if(p1 && p2){
            if(p1.value.length < 8){
                alert("Password must be at least 8 characters");
                e.preventDefault();
                return;
            }
            
            if(p1.value !== p2.value){
                alert("Passwords do not match!");
                e.preventDefault();
                return;
            }
            
            // Check password strength
            if(!/[A-Z]/.test(p1.value)){
                if(!confirm("Password should contain at least one uppercase letter. Continue anyway?")){
                    e.preventDefault();
                    return;
                }
            }
        }
    });
}

// ================= LOGIN VALIDATION =================
let login = document.getElementById("loginForm");

if(login){
    login.addEventListener("submit", function(e){
        let emailInput = login.querySelector("input[type=email]");
        
        if(emailInput && !emailInput.value.includes("@")){
            alert("Invalid email!");
            e.preventDefault();
        }
    });
}

// ================= EMAIL CHECK (AJAX) =================
let emailField = document.getElementById("email");

if(emailField){
    let timeout = null;
    
    emailField.addEventListener("keyup", function(){
        let email = emailField.value;
        let status = document.getElementById("emailStatus");
        
        // Clear previous timeout
        clearTimeout(timeout);
        
        if(email.length < 3){
            if(status) status.innerHTML = "";
            return;
        }
        
        // Debounce - wait 500ms after user stops typing
        timeout = setTimeout(function(){
            fetch("checkUser.php?email=" + encodeURIComponent(email))
                .then(response => response.json())
                .then(data => {
                    if(status){
                        if(data.status === "exists"){
                            status.innerHTML = "❌ Email already registered";
                            status.style.color = "red";
                        } else if(data.status === "available"){
                            status.innerHTML = "✅ Email available";
                            status.style.color = "green";
                        } else if(data.status === "invalid"){
                            status.innerHTML = "⚠️ Invalid email format";
                            status.style.color = "orange";
                        }
                    }
                })
                .catch(error => {
                    console.error("Error checking email:", error);
                });
        }, 500);
    });
}

// ================= LIVE PASSWORD MATCH CHECK =================
let pass = document.getElementById("pass");
let confirmPass = document.getElementById("confirmPass");
let msg = document.getElementById("passMsg");

if(pass && confirmPass && msg){
    confirmPass.addEventListener("keyup", function(){
        if(confirmPass.value.length === 0){
            msg.innerHTML = "";
            return;
        }
        
        if(pass.value !== confirmPass.value){
            msg.innerHTML = "❌ Passwords do not match";
            msg.style.color = "red";
        } else {
            msg.innerHTML = "✅ Passwords match";
            msg.style.color = "green";
        }
    });
}

// ================= PASSWORD STRENGTH INDICATOR =================
if(pass){
    let strengthIndicator = document.createElement("small");
    strengthIndicator.id = "passStrength";
    pass.parentElement.appendChild(strengthIndicator);
    
    pass.addEventListener("keyup", function(){
        let strength = 0;
        let value = pass.value;
        
        if(value.length >= 8) strength++;
        if(value.length >= 12) strength++;
        if(/[a-z]/.test(value)) strength++;
        if(/[A-Z]/.test(value)) strength++;
        if(/[0-9]/.test(value)) strength++;
        if(/[^a-zA-Z0-9]/.test(value)) strength++;
        
        let text = "";
        let color = "";
        
        if(value.length === 0){
            text = "";
        } else if(strength <= 2){
            text = "Weak password";
            color = "red";
        } else if(strength <= 4){
            text = "Medium password";
            color = "orange";
        } else {
            text = "Strong password";
            color = "green";
        }
        
        strengthIndicator.innerHTML = text;
        strengthIndicator.style.color = color;
    });
}
