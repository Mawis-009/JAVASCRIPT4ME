// query selecter

// think of its like universal selecter ...it does not need to declare more in document.get things 

let elements = document.querySelector("#btn"); // select first find and bring it here ....other he does not know
console.log(elements);  

let all_elements = document.querySelectorAll(".text"); // select all in the list; return node list
console.log(all_elements);  


console.log(document.body.firstChild);



// there is 3types of properties nodes in DOM tree 
// text, comments and elements..
// elements is mostly used and seen by developers and other are ignored

// to not get text in return use proper key word to specially get element in child 



let div = document.getElementsByTagName("div")[0];
console.log(div.lastElementChild);
