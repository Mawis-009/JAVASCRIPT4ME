let age = 22;

let message = age>= 18 ? 'you are an adult' : 'you are a minor';
console.log(message);


// alternative for: 
//  let message;
//  if(age>=18){
//     message = 'you are an adult';
//  }else{
//     message = "you are an minor";
//  }


let time = 16;
let greeting = time < 12 ? "good morning ": "good afternoon";
console.log(greeting);


let isStudent = true;
let msg = isStudent ? "you are a student ": " you are not  a studnet";
console.log(msg);       

let purchase = 150;
// let discount = purchase > 100 ? " you get a 10% discount": " you don't get discount";
let discount = purchase > 100 ? 10: 0;
console.log(`your total is $${purchase - purchase * (discount/100)}`);
// console.log(discount);
