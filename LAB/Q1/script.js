let text = document.querySelector("#text");
let ask = Number(window.prompt("helo"));
let reversed = 0;



function reverseNum(){
    while(ask != 0){
    rem = ask % 10;
    reversed = reversed * 10 + rem;
    ask = Math.floor(ask / 10);
    
    }
    text.textContent = reversed;
}

reverseNum(ask);

