// //14. Write a JavaScript program to sort the items of an array.
// Sample array : var arr1 = [ 3, 8, 7, 6, 5, -4, 3, 2, 1 ]; Sample Output : -4,-3,1,2,3,5,6,7,8


const Sarray = [3, 8, 7, 6, 5, -4, -3, 2, 1];

// Sarray.sort((a, b)=> a-b);    - shortcut for sorting a-b for ascending b-a for decending.......

for(let i=0; i<Sarray.length; i++){
    for(let j=0; j<Sarray.length-1; j++){
        if(Sarray[j] > Sarray[j+1]){
            let temp = Sarray[j];
            Sarray[j] = Sarray[j+1];
            Sarray[j+1] = temp;
        }
    }
}

console.log(Sarray);