const loginForm = document.getElementById("loginForm");

if (loginForm) {

    loginForm.addEventListener("submit", function(e){

        e.preventDefault();

        const username = document.querySelector("input[type='text']").value;

        const password = document.querySelector("input[type='password']").value;

        if(username === "admin" && password === "RR@2026"){

            window.location.href = "admin-dashboard.html";

        }

        else{

            alert("Invalid Username or Password");

        }

    });

}
const logoutBtn = document.getElementById("logoutBtn");

if(logoutBtn){

    logoutBtn.addEventListener("click",function(){

        window.location.href="admin-login.html";

    });

}
const viewButtons=document.querySelectorAll(".view-btn");

viewButtons.forEach(function(btn){

    btn.addEventListener("click",function(){

        window.location.href="quotation-details.html";

    });

});

const backBtn=document.querySelector(".back-btn");

if(backBtn){

    backBtn.addEventListener("click",function(){

        window.location.href="admin-dashboard.html";

    });

}