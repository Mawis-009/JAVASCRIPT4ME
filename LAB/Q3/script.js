

let input = window.prompt("enter a word: ");
let vowel = "aeiou";
let count = 0;


for(let v of vowel){
    for(let L of input){
        if(L.toLowerCase() === v){
            count++;
        }
    }
}

console.log(count);