
document.addEventListener("click", function() { 
    document.getElementById("book").addEventListener("click",function(event){
        event.preventDefault(); 
        window.location.href="book.php";
    });

    });
    document.addEventListener("click", function() { 
        document.getElementById("log").addEventListener("click",function(event){
             
            window.location.href="SL.php";
        });
    
        });
        document.addEventListener("click", function() { 
            document.getElementById("about").addEventListener("click",function(event){
                event.preventDefault(); 
                window.location.href="about.php";
            });
        
            });       
            document.addEventListener("click", function() { 
                document.getElementById("contact").addEventListener("click",function(event){
                    event.preventDefault(); 
                    window.location.href="contact.php";
                });
            
                });       