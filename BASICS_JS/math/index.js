// math = built-in object that provides a collection of properties and methods


console.log(Math.PI);


let x = 3.21;
let y = 2;
let z = 2;

z = Math.round(x);  // round the value

z = Math.floor(z); // round the value to floor
z = Math.ceil(y);  // round the value to ceilling 

z = Math.pow(z, y); // z to the power y is + 
z = Math.sqrt(z); // square root
z = Math.log(z); // logarithm


x = Math.abs(z);
z = Math.sign(x);

let max = Math.max(x, y, z); // it gets the maximum value among them three

let min = Math.min(x, y, z); // it wil find the minimum
console.log(max);

console.log(z); 