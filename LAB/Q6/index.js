//6. Write a JavaScript program to calculate number of days left until next Christmas.

let remain = new Date();
let Christmas = new Date('2026-12-25');

const time1 = remain.getTime();
const time2 = Christmas.getTime();


const timeDiff = time2 - time1;
console.log(timeDiff);
const dayDiff = timeDiff/(24*60*60*1000);

console.log(Math.floor(dayDiff));
