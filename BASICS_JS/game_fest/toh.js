const one = document.getElementById("oneCheck");
const two = document.getElementById("twoCheck");
const three = document.getElementById("threeCheck");
const four = document.getElementById("fourCheck");
const five = document.getElementById("fiveCheck");
const six = document.getElementById("sixCheck");
const seven = document.getElementById("sevenCheck");
const eight = document.getElementById("eightCheck");
const nine = document.getElementById("nineCheck");

const boxes = document.querySelectorAll(".inputBox");

let redTurn = true;

boxes.forEach(box => {
    box.addEventListener("click", function () {

        if (redTurn) {
            this.classList.add("red");
        } else {
            this.classList.add("blue");
        }

        redTurn = !redTurn;
    });
});