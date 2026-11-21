let car_Collection = ["mustang", "bmv", "porche", "rangeRover"];

car_Collection.push("audi", "pagani");

console.log(car_Collection);

let poped_one = car_Collection.pop();

console.log(" it is one deleted one is ", poped_one);


// convert the array to string
console.log(car_Collection.toString());
console.log(car_Collection);



// concat
 
let heros = ["thor", "spider", "ironman"];
let dc_heros = ["superman", "aquaman"];
let indian = ["crish"]

let movie = heros.concat(dc_heros, indian);

console.log(movie);



// unshift  _ add the element to front and
// shift _ pop a value of the front.. thank you

dc_heros.unshift("wonder_women");
console.log(dc_heros);

heros.shift();
console.log(heros);



// slice()

let fruits = [
    "Apple",
    "Banana",
    "Orange",
    "Mango",
    "Grapes",
    "Pineapple",
    "Papaya",
    "Watermelon",
    "Strawberry",
    "Kiwi"
];

console.log(fruits);

console.log(fruits.slice(1, 4));

console.log(fruits.slice(4)); // 4 to end all & if you leave empty then all array values will come


// splice
// add rmove, replace
// syntax splice(startindex, delcount , newelement) 

console.log(fruits.splice(2, 3, "hello", "me", "mah"));


// replace work like delete the same index and put the new element right there..

