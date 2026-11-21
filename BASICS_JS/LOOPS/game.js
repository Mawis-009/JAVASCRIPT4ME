let gameNum = 25;
let userNum = prompt("Enter the correct number:");

while (userNum != gameNum) {
    userNum = prompt("Not correct. Try again:");
}

console.log("Access granted");