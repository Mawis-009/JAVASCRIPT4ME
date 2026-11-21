// let div = document.querySelector("div");
// console.log(div);


// let valu = div.getAttribute("id");
// console.log(valu);                      // gets the id name;


// let val = div.getAttribute("name");
// console.log(val);                       // the name value


let p_class = document.querySelector("p");
console.log(p_class.getAttribute("class"));  // get the class name



//setAttribute;

let pra = document.querySelector("p");
console.log(pra.setAttribute("class", "newclass"));




//node.style

let div = document.querySelector("div");
div.style.backgroundColor = "green";
div.style.fontSize = "30px";


// create new element
let newBtn = document.createElement("button");
newBtn.innerText = "click me";
console.log(newBtn); 


//get the element then 
/* 
    let div = document.querySelector("div");
    div.append(newButn);        add into a last

    div.prepend(newBtn);        add into front


    div.before(newBtn);      just before the element group out of box 

    div.after(newBtn);       just after the element group out of box ;;



    to delete 

    let para = document.querySelecter("p");
    para.remove();

    newHeading.remove();
*/