// const student = {
//     fullName : "mabis pahari",
//     mark : 90,
//     printMarks: function (){
//         console.log("marks: ",this.mark);
//     }
// }


const employee = {
    //simple way to define fuction...
    calcTax(){
        console.log("tax rate is 10%");
    }, 
};

const karanArjun = {
    salary : 5000,
    calcTax(){
        console.log("tax rate is 20%");
    }
};
// const karanArjun1 = {
//     salary : 5000
// };
// const karanArjun2 = {
//     salary : 5000
// };

karanArjun.__proto__ = employee;
// karanArjun1.__proto__ = employee;
// karanArjun2.__proto__ = employee;
