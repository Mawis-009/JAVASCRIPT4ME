let username;
let ola;


// username = window.prompt("what's your username?");



document.getElementById("mybutton").onclick = function(){
    username = document.getElementById("mytext").value;
    console.log(username);

    document.getElementById("meh1").textContent = `hello ${username}`;
}


document.getElementById("hello").onclick = function(){
    ola = window.prompt("what do you want to try ?");
    console.log(ola);
}
