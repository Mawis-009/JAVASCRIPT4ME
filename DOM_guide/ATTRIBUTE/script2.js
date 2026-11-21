let div = document.querySelector("div");
console.log(div);


//getattribute

let id = div.getAttribute("id");
console.log(id); 


//setAttribute
let para = document.querySelector("p");
console.log(para.setAttribute("class", "newClass"));


//node.style

let h1 = document.querySelector("h1");



//create element 

let newBtn = document.createElement("button");
newBtn.textContent = "click me";                                                                                       
console.log(newBtn);


//using div which is already select at top so ...
//this is append elements inside div
div.append(newBtn);
div.prepend(newBtn);
div.before(newBtn);
div.after(newBtn);




// delete node.remove
//usering para
para.remove();
