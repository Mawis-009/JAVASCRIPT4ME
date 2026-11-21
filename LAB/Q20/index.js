//20. Write a JavaScript function to get time differences in days between two dates.

let time1 = new Date(2021, 12, 30);
let time2 = new Date(2022, 12, 30);

function daycal(){
    const time_a = time1.getTime();
    const time_b = time2.getTime();
    const timediff = Math.abs(time_a - time_b);
    console.log(timediff);
    const Daydiff = timediff/(24*60*60*1000);
    console.log(Math.floor(Daydiff) + " days");  
}

daycal();