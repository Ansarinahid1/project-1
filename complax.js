const SignUpbtn = document.getElementById('SignUpbtn');
const loginbtn = document.getElementById('loginbtn');

const loginform = document.getElementById('login');
const signupform = document.getElementById('signup');

SignUpbtn.addEventListener('click', function () {
    loginform.style.display = "none";
    signupform.style.display = "block";
});

loginbtn.addEventListener('click', function () {
    loginform.style.display = "block";
    signupform.style.display = "none";
});
