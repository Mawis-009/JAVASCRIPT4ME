// ==================================================
// 1. NORMAL CODE
// ==================================================

console.log("one");
console.log("two");
console.log("three");


// ==================================================
// 2. FUNCTION
// ==================================================

function hello() {
    console.log("hello");
}

hello();


// ==================================================
// 3. setTimeout()
// ==================================================

setTimeout(hello, 2000);

console.log("four");


// ==================================================
// 4. ARROW FUNCTION
// ==================================================

const hell = () => {
    console.log("hello world");
};

hell();


// Arrow function with setTimeout
const bello = () => {
    console.log("hello");
};

setTimeout(bello, 3000);


// ==================================================
// 5. CALLBACK FUNCTION
// ==================================================

function sum(a, b) {
    console.log(a + b);
}

function calculator(a, b, sumCallback) {
    sumCallback(a, b);
}

calculator(2, 4, sum);


// ==================================================
// 6. CALLBACK WITH setTimeout()
// ==================================================

function getData(dataId, getNextData) {
    setTimeout(() => {
        console.log("data:", dataId);

        if (getNextData) {
            getNextData();
        }
    }, 3000);
}


// ==================================================
// 7. MULTIPLE ASYNC CALLS
// ==================================================

// Each call starts its own timer.
// They do not wait for each other.

getData(1);
getData(2);
getData(3);


// ==================================================
// 8. CALLBACK HELL
// ==================================================

// To run one after another:

getData(1, () => {
    getData(2, () => {
        getData(3);
    });
});


// ==================================================
// 9. PROMISE
// ==================================================

let promise1 = new Promise((resolve, reject) => {
    console.log("I am promise");

    resolve("success");
});


// Promise states:
//
// pending
// fulfilled → resolve()
// rejected  → reject()


// ==================================================
// 10. .then()
// ==================================================

promise1.then((res) => {
    console.log(res);
});


// ==================================================
// 11. .catch()
// ==================================================

const getPromise = () => {
    return new Promise((resolve, reject) => {
        console.log("I am a promise");

        reject("failed");
    });
};

let promise = getPromise();

promise.then(() => {
    console.log("promise fulfilled");
});

promise.catch(() => {
    console.log("promise failed");
});


// ==================================================
// 12. PROMISE WITH setTimeout()
// ==================================================

function getData2(dataId) {
    return new Promise((resolve, reject) => {

        setTimeout(() => {
            console.log("data:", dataId);

            resolve("success");

        }, 3000);

    });
}


// Using .then()

getData2(1).then((res) => {
    console.log(res);
});


// ==================================================
// 13. PROMISE CHAIN
// ==================================================

getData2(1)
    .then((res) => {
        console.log(res);
        return getData2(2);
    })
    .then((res) => {
        console.log(res);
        return getData2(3);
    })
    .then((res) => {
        console.log(res);
    });


// ==================================================
// 14. ASYNC FUNCTION 1
// ==================================================

function asyncfuc() {
    return new Promise((resolve, reject) => {

        setTimeout(() => {
            console.log("some data1");
            resolve("success");

        }, 5000);

    });
}


// ==================================================
// 15. ASYNC FUNCTION 2
// ==================================================

function asyncfuc2() {
    return new Promise((resolve, reject) => {

        setTimeout(() => {
            console.log("some data2");
            resolve("success");

        }, 5000);

    });
}


// ==================================================
// 16. PROMISE CHAIN WITH VARIABLES
// ==================================================

console.log("fetching data1");

let p1 = asyncfuc();

p1.then((res) => {

    console.log(res);

    console.log("fetching data2");

    let p2 = asyncfuc2();

    p2.then((res) => {
        console.log(res);
    });

});


// ==================================================
// 17. SAME THING USING DIRECT PROMISE CHAIN
// ==================================================

// asyncfuc()
//     .then((res) => {
//         console.log(res);
//         return asyncfuc2();
//     })
//     .then((res) => {
//         console.log(res);
//     });


// ==================================================
// IMPORTANT ORDER TO REMEMBER
// ==================================================
//
// Normal Code
//     ↓
// Function
//     ↓
// setTimeout()
//     ↓
// Callback
//     ↓
// Callback Hell
//     ↓
// Promise
//     ↓
// .then()
//     ↓
// .catch()
//     ↓
// Promise Chain
//
// ==================================================

function api(){
    return new Promise((resolve, reject) => {
        setTimeout(() =>{
            console.log("weather data");
            resolve(200);

        },2000);
    });    
}

//we need to use await only in async function ...in other function that wil not work
async function getWeatherData(){
    await api(); //1st
    await api(); //2nd
}


async function gillo(){
    console.log("hello");
}

//funciton getdata up line is working here

//async -await
async function getAllData(){
    await getData(1);
    await getData(2); // run one by one
}

//iife: immediattely

(function (){

})();


(async function(){
    await api(); //1st
    await api(); //2nd
})(); // this code will auto run without being called...that is called iife