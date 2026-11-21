function vowelCount(str){
    let count = 0; 


    for(const char of str){
        let up = char.toLowerCase();
        if(up==='a' || up=== "e" || up=== "i" || up=== "o" ||up === "u"){
            count++;
        }
    }
    console.log("the vowel count on this function is :", count);    
    return count;
}

let arrowfun = (str) => {
    let count = 0; 
     for(const char of str){
        let up = char.toLowerCase();
        if(up==='a' || up=== "e" || up=== "i" || up=== "o" ||up === "u"){
            count++;
        }
    }
    return count;
}



