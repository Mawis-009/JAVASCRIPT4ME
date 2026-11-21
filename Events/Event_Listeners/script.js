let b1 = document.querySelector("#b1");

b1.addEventListener("click",() => {
    console.log("button was clicked");
})

b1.addEventListener("click", () => {
    console.log("button was clicked - handle 2 ");
});

const handle3 = () => {
    console.log("button was clicked handler3");
}

b1.addEventListener("click",handle3);


b1.removeEventListener("click",handle3);