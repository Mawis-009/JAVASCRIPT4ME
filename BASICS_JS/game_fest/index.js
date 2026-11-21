// document.getElementById("mybutton").onclick = function () {
//     let generator = Math.floor(Math.random() * 100);
//     document.getElementById("meh2").textContent = generator;
// };

let ent = document.getElementById("init");
let comment = document.getElementById("comment");
let ranum = Math.floor(Math.random() * 50);

document.getElementById("btn").onclick = function(){

    let guess = Number(ent.value);

    if(guess === ranum){
        comment.textContent = "correct";
    }else if(guess < ranum){
        comment.textContent = "little higher";
    }
    else{
        comment.textContent = " little lower";
    }
}