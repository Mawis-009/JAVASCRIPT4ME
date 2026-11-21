let b1 = document.querySelector("#b1");

// b1.ondblclick = () => {
//     console.log("b1 was clicked");
//     let a = 23;
//     a++;
//     console.log(a);//24
// }
b1.onclick = (e) => {
    console.log(e);
    console.log("b1 was clicked");
    let a = 23;
    a++;
    console.log(a);//24

    console.log(e.type);
    console.log(e.target);
    console.log(e.clientX, e.clientY);

}


// no double handling is allowed in js and inline and external js between external is high priority


let box = document.getElementById("box");
box.onmouseover = () =>{
    box.innerText = "what are you doing over me";
    alert("remove that mouse form there !!!");
}