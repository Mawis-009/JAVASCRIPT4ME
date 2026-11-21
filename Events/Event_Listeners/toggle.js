let modeBtn = document.querySelector("#mode");

let body = document.querySelector("body");
let currMode = "light";

modeBtn.addEventListener("click", () => {
    if(currMode == "light"){
        currMode = "dark";
        // document.querySelector("body").style.backgroundColor = "black";
        // document.querySelector("#mode").textContent = "click to white mode: ";
        
        body.classList.add("dark");
        body.classList.remove("white");
    }else{
        currMode = "light";     
        // document.querySelector("body").style.backgroundColor = "white";
        // document.querySelector("#mode").textContent = "click to dark mode: ";

        body.classList.add("white");
        body.classList.remove("dark");

    }

    console.log(currMode);
})