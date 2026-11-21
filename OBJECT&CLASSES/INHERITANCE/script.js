class Parent {
    hello(){
        console.log("hello");
    }
}

class Child extends Parent{

}

let ram = new Child();
ram.hello();




//2nd example 

class Person{

    constructor(){
        this.species = "homo";
    }


    eat(){
        console.log("eat");
    }

}

class IT extends Person{
    constructor(branch){
        super(); // to invoke parent class constructor
        this.branch = branch;
    }
    work(){
        //to eat before work then you can you use super keyword here
        super.eat();
        console.log("solve coding problem");
    }
}

let abiObj = new IT("info technology");
abiObj.work();
abiObj.eat();


//parent 
//constructer(name){
//this.name = name } here // parent construter have a parameter needed in constructer 


//child 
//constructer(name){
 // super(name);  it also need to pass to upper class okay if not error

 //}