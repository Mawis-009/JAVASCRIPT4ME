let div = document.querySelector("body");

let newBtn = document.createElement("button");
newBtn.innerText = "click me";


div.append(newBtn);
newBtn.style.backgroundColor = "red";
newBtn.style.color = "white";

newBtn.onclick = function(){
    document.getElementById("notice").textContent = "teri toh behen k laude";

}


let pp = document.querySelector("p");

pp.setAttribute("class", "myClass");
pp.classList.add("newClass");
