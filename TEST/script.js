// practice question

let btn = document.createElement("button");
let body = document.querySelector("body");
body.append(btn);
btn.innerText = "click me !";
btn.style.backgroundColor = "red";
btn.style.color = "white";


let para = document.querySelector("p");
// let cls = para.getAttribute("class");
// console.log(cls);
// let setting = para.setAttribute("class", "newCls");
// console.log(setting);



//useing para
para.classList.add("newCls");