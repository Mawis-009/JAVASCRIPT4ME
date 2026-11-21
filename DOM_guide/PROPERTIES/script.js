//innerText: return the text content of the element and all its children

let div = document.querySelector("div");
console.log(div);


let heading = document.querySelector("h4");


let head = document.querySelector("h2");
console.dir(head.innerText);

head.innerText = head.innerText + " is best nickname i could find here is godawari for me"; // concat with plus sign
console.log(head);


let divs = document.querySelectorAll(".box");
console.log(divs[0]);

divs[0].innerText = "momo";
divs[1].innerText = "kema+noodle";
divs[2].textContent = "buff_chilly";


let count = 0; 
for(div of divs){
    div.textContent = `unique value ${count}`;
    count++;
    }





