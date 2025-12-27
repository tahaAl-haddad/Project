document.addEventListener("click", function() { 
    document.getElementById("log").addEventListener("click",function(event){
        event.preventDefault(); 
        window.location.href="login.php";
    });
    document.getElementById("sign").addEventListener("click",function(event){
        event.preventDefault(); 
        window.location.href="sign.php";
    });
});
