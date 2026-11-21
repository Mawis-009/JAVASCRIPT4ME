
const mytext = document.getElementById("mytext");
const mysubmit = document.getElementById("mySubmit");
const resultElement = document.getElementById("resultElement");

let age;

mysubmit.onclick = function() {

    age = mytext.value;
    age = Number(age);
    
    if(age >= 18){
        resultElement.textContent = `you are old enough to enter this site`
    }else{
        resultElement.textContent = `no no no`
    }
}





// let time = 9;

// if(time < 12){
//     console.log("good morning");
// }else{
//     console.log("good afternoon ! ");
// }


// let isStudent = false;

// if(isStudent){
//     console.log("you are the student ");
// }else{
//     console.log("you are not a student ");

// }

// let hasLicense = true;


// if(age >= 16){
//     console.log("you are old enough to drive");
    
//     if(hasLicense){
//         console.log("you have your license");
//     }else{
//         console.log("you do not have your license yet !");
//     }
// }else{
//     console.log("you must be 16+ to have a license");
// }