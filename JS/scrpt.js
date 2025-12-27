window.onload = function() {
    alert("Please insert all the information");
}

document.getElementById("reg").onsubmit = function () {
   
    var passport = document.querySelector("#pass").value;
   
    var country = document.querySelector("select[name='Country']").value;
    var goingTime = document.getElementById("goingTime").value;

    var Reset=document.querySelector("#res").value;

    

    
if(document.querySelector("#pass").value == ""){
    alert("insert your passport");
    return false;
}


if(document.getElementById("goingTime").value   =="" || document.getElementById("returningTime").value==""){
    alert("insert the time");
    return false;
}
//if(document.getElementById("returningTime").value==""){
  //  alert("insert the time");
    //return false;
//}

else{
    alert("booking is successfuly completed MS."+ document.querySelector('#name').value+"....we will send your ticket when it is ready...."+"Thank you for choosing our website")
return true;}
}
function theChecker() {
    if (document.Register.agree.checked == true)
        document.Register.ok.disabled = false;
    else
        document.Register.ok.disabled = true;
}

document.getElementById("Register").onsubmit(function(event){
    var sure = document.querySelector("#sure").addEventListener.value;
        if(document.querySelector("#sure") ==""){
            alert("are you sure?...please click in the box if yiu are sure");
        event.preventDefault();}
});
document.addEventListener("click", function() {
    const goBackButton = document.getElementById("back");
    goBackButton.addEventListener("click", function() {
        window.history.back();
});
});
//document.getElementById("res").addEventListener("click", function() {
    
  //  alert("Form has been reset.");}
//);
