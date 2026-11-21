/*
17. Write a JavaScript conditional statement to find the largest of five numbers. Display an
alert box to show the result taking input using prompt
*/

let arrNum = [];
for(let i=0; i<5; i++){
    let fix = i+1;
    arrNum[i] = window.prompt("enter a five number "+ fix);
}

arrNum.sort((a, b )=> a-b);
alert(" big number is " + arrNum[arrNum.length-1]);


