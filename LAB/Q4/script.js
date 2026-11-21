



document.getElementById("btn").onclick = function(){
    let result = document.getElementById("int").value.split(" ").map(word => word[0].toUpperCase() + word.slice(1)).join(" ");
    let output = document.getElementById("output");
    output.textContent = result;
    console.log("hello");
}
