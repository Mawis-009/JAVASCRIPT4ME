// design a game tictac to game with the help of checked box and js



const myCheckBox = document.getElementById("myCheckBox");
const visaBtn = document.getElementById("visaBtn");
const mastercard = document.getElementById("mBtn");
const paypalBtn = document.getElementById("paypalBtn");
const subResult = document.getElementById("subResult");
const paymentResult = document.getElementById("paymentResult");


mySubmit.onclick = function(){
    if(myCheckBox.checked){
        subResult.textContent = `you are subscribed !`;
    }
    else{
        subResult.textContent = `you are not subscribed to this`;
    }

    if(visaBtn.checked){
        paymentResult.textContent = `you are paying with visa card`;
    }
    else if(mastercard.checked){
        paymentResult.textContent = `you are paying with master card`;
    }
    else if(paypalBtn.checked){
        paymentResult.textContent = `you are paying with paypal wallet`;
    }
    else{
        paymentResult.textContent = `please select the payment method`;
    }
}