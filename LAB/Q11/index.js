//10. Write a JavaScript program that accept n number of integers into array and display the
// larger

let ask = Number(window.prompt("hou many number you want to enter: "));
let arr = [];

for(let i=0; i<ask; i++){
    arr[i] = Number(window.prompt(`enter a ${i}:`));
}

let small = arr[0];

for(let i=1; i<arr.length; i++){

    if(arr[i] < small){
        small = arr[i];
    }
}

console.log("smaller number  : " + small);
