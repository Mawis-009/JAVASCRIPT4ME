let student = {
    name: "rahul kumar",
    age: 30,
    cgpa: 2.3,
    isPasa: true,
};


for(let love in student){
    console.log("key = ", love, "value", student[love]);
}



for(let i=1; i<=100; i++){


    if( i % 2 !== 0){
        console.log("i = ", i);
    }
}