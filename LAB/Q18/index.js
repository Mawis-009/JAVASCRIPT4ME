//18. Write a JavaScript function to get difference between two dates in days.


const out = document.getElementById("out");

document.getElementById('btn').onclick = function(){
    let date1 = new Date(document.getElementById("date1").value);
    let date2 = new Date(document.getElementById("date2").value);

    let difference = Math.abs(date2-date1);
    let result = difference / (1000 * 60 * 60 * 24);
      out.textContent = `${result} days`;
     
    }
    