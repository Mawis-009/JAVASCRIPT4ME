let box1 = document.querySelector("#box1");
let box2 = document.querySelector("#box2");



box1.onmouseover = () => {
    box1.textContent = "";
    box1.classList.add("dark");

    box2.textContent = "click me";
    box2.classList.add("white");
    box2.classList.remove("dark");
};

box2.onmouseover = () => {
    box2.textContent = "";
    box2.classList.add("dark");

    box1.textContent = "click me";
    box1.classList.add("white");
    box1.classList.remove("dark");
};