//19. Write a JavaScript program to calculate age taking input using form.
let ask = document.getElementById("dt");
let now = new Date();
console.log(now);


document.getElementById("btn").onclick = function(){
    const time1 = now.getTime();
    const time2 = new Date(ask.value).getTime();
    const timediff = time1 - time2;
    console.log(timediff);
    const yeardiff = timediff/(365*24*60*60*1000);
    console.log(Math.floor(yeardiff) + " years");  

}