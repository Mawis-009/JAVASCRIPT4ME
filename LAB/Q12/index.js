// 12. Write a JavaScript function to check whether an `input` is an array or not

// let input = window.prompt("input: ");

// if(input.split(" ").length > 1){
//     console.log("it is array");
// }else{
//     console.log("it is not array");
// }

let input = window.prompt("input: ");

if (Array.isArray(input)) {
    console.log("It is an array");
} else {
    console.log("It is not an array");
}