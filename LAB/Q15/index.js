/*15. Write a JavaScript program to display the colors in the following way :
Here is the sample array: color = ["Blue ", "Green", "Red", "Orange", "Violet", "Indigo",
"Yellow "]; o = ["th","st","nd","rd"]
Output
"1st choice is Blue ."
"2nd choice is Green."
"3rd choice is Red."
*/

let colors = ["Blue ", "Green", "Red", "Orange", "Violet", "Indigo", "Yellow "];
let rank;

for(let i=0; i<colors.length; i++){

    let fix = i+1;

    if(fix==1){
        rank = 'st';
    }else if(fix==2){
        rank = 'nd';
    }
    else if(fix==3){
        rank = 'rd';
    }else{
        rank = 'th';
    }
    
    console.log(i+1 + rank +' choice is '+ colors[i])
}


