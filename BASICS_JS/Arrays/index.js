// let marks = [94, 43, 23, 22];

// console.log(marks);
// console.log(marks.length);

// // array is js is obj with key is index and values are elements



// let heros = ["iron", "thor", "spiderman"];
// // console.log(heros);

// // let hero = heros[1];
// // console.log(hero);


// for(let i=0; i<heros.length; i++){
//     console.log(heros[i]);
// }

// for(let hero of heros){
//     console.log(hero.toUpperCase());
// }



let arr_marks = [85, 97, 44, 37, 76, 60];

let total = 0; 

for( let ind of arr_marks){
    total += ind;
}

let sum = total/ arr_marks.length;
console.log(`average marks of class ${sum}`);


// so now for discount

let prices = [250, 645, 300, 900, 40];

for(let i=0; i<=4; i++){
    prices[i] -= prices[i] * 10/100;
}

console.log(prices);