console.log("hellow");

"abc".toUpperCase();

[1,2,3].push(3);


let name;
function greet(name){
    console.log("hello, ", name);
}

greet("mabis"); 

function hello(){
    console.log("keep going");
}

let a = 0;

while(a<5){
    hello();
    console.log(a);
    a++;
}

// function init(msg){
//     console.log(msg);
// }

// init("l love kd");


// function sum(n1, n2){
//     console.log(n1 + n2);
// }

// sum(3,2);

// sum(33, 33);


// function sum(x, y){
//     s = x + y;
//     console.log("before return");
//     return s;
//     console.log("after return"); // after return no code gonna excute...thank you 
// } /// inside x and y is the local variable and block scope...


//arrow function

const arrowFun = (a, b) => {console.log(a+b)};


const arrowMul_Fun = (a, b) => {console.log(a*b)}; // it is modern day js function which is recently indroduced yearly


const printhello = () => {console.log("hello world")};
printhello();