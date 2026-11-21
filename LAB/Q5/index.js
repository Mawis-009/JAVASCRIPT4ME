const today = new Date();

const dd = String(today.getDate()).padStart(2, '0');
const mm = String(today.getMonth() + 1).padStart(2, '0');
const yy = today.getFullYear();
const month = today.toLocaleString('default', {month: 'long'});
const week = today.toLocaleString('default', {weekday: 'long'}); 

let f1 = mm + '-' + dd + '-' + yy;
let f2 = mm + '/' + dd + '/' + yy;
let f3 = dd + '-' + mm + '-' + yy;
let f4 = dd + '/' + mm + '/' + yy;
let f5 = yy + ' ' + month + ' ' + dd + ' ' + week;


console.log(f1);
console.log(f2);
console.log(f3);
console.log(f4);
console.log(f5);
