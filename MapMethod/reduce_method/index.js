//// performs some operation & reduces the array to single value. it returns that single value.


const arr = [1,2,3,4];

const output = arr.reduce((res, curr ) => {           //res is variabel like previous store the sum each time
    return res + curr;
})

console.log(output);




const tarry = [4,5,6,2];

const biger = tarry.reduce((pre, cur ) => {
    return pre > cur? pre : cur;
});

console.log("it is a bigger number ", biger);


let bigOne = tarry[0];
for(let i=0; i<tarry.length; i++){
    if(tarry[i]>bigOne){
        bigOne = tarry[i];
    }
}

console.log(bigOne);




