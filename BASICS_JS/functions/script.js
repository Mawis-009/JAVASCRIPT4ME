function abc(){
    console.log("hello");
}

function hello(abc){
    return abc;
}
 


let arr = ["mero", "nam", "mawis", "ho"];

arr.forEach(function printVal(val){
    console.log(val);
});


arr.forEach ((val, idx, arr) => {
    console.log(val.toLowerCase(), idx, arr);
})


let arrNum = [1,2,3,4,5];

arrNum.forEach(function squareMaker(num){
    console.log(num*num);
})

let calcSq = (num) => {
    console.log(num * num);
};

arrNum.forEach(calcSq);