//9. Write a JavaScript program that accept three integers and display the larger and smaller.

   document.getElementById("btn").onclick = function() {

    let num1 = Number(document.getElementById("num1").value);
    let num2 = Number(document.getElementById("num2").value);
    let num3 = Number(document.getElementById("num3").value);

    // BIG
    if (num1 > num2) {
        if (num1 > num3) {
            console.log("num1 is big");
        } else {
            console.log("num3 is big");
        }
    } else {
        if (num2 > num3) {
            console.log("num2 is big");
        } else {
            console.log("num3 is big");
        }
    }

    // SMALL
    if (num1 < num2) {
        if (num1 < num3) {
            console.log("num1 is small");
        } else {
            console.log("num3 is small");
        }
    } else {
        if (num2 < num3) {
            console.log("num2 is small");
        } else {
            console.log("num3 is small");
        }
    }
}