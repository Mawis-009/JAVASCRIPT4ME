// const = a variable that can't be changed

const PI = 3.14159;
let radius;
let circumference;


// radius = window.prompt("enter the radius of circle? : ");
// radius = Number(radius);



document.getElementById("Mysubmit").onclick = function(){
    radius = document.getElementById("mytext").value;
    radius = Number(radius);
    circumference = 2 * PI * radius;
    document.getElementById("pickme").textContent = circumference + "cm";

}