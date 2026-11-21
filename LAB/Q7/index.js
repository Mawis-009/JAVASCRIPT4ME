// 7. Write a JavaScript program to calculate addition, subtraction, multiplication and division
// of two numbers (input from user).

let num1 = document.getElementById("num1");
let num2 = document.getElementById("num2");
let output = document.getElementById("output");

document.getElementById("add").onclick = () => {
    output.textContent = Number(num1.value) + Number(num2.value)
};

document.getElementById("sub").onclick = () => {
    output.textContent = Number(num1.value) - Number(num2.value);
}
document.getElementById("mul").onclick = () => {
    output.textContent = Number(num1.value) * Number(num2.value);
}
document.getElementById("div").onclick = () => {
    output.textContent = Number(num1.value) / Number(num2.value);
}