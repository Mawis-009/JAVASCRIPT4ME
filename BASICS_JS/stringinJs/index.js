// let name = "mabis";

// console.log(name);

// console.log(name.length); // lenght of the string
// console.log(name[0]);  // it is char individual char

// // templete literals

// let sentence = `this is template literal`;
// console.log(sentence);


// let obj = { 
//     item = 'pen',
//     price = 10,
// };

// console.log('the cost of the pen is ', obj.item, 'is', obj.price, 'rupees');


// let output = `the cost of ${obj.item} is ${obj.price} rupee`;

// let str = "hellowrold";


// let hello = str.toUpperCase();
// console.log(hello);

// let sttr = "                   jus         lskjdf          kkk        ";
// console.log(sttr.trim()); // front and end space trim the space part



// console.log(str.replaceAll("he", "p"));
// // replce for one time and replaceAll for as you util finished .... 

let ask = prompt("Enter your name: ");
let at = "@";

let len = ask.length;
let fullname = at.concat(ask);
let final = fullname.concat(len);

console.log(final);