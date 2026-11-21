//8. Write a JavaScript program that accept two integers and display the larger and smaller


document.getElementById("btn").onclick = function(){ 
 
    let num1 = Number(document.getElementById("num1").value); 
    let num2 = Number(document.getElementById("num2").value); 
    let output = document.getElementById("output"); 
     
    if(num1 > num2){ 
        output.textContent = `big = ${num1}
        small = ${num2}`;
    }else{ 
        output.textContent = `big = ${num2}
        small = ${num1}`;
    } 
}