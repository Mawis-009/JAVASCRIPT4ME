class carCompany{

    constructor(brand, mileage){
        console.log("new objected created..");
        this.brand = brand;
        this.mileage = mileage;
    }

    start(){
        console.log("start");
    }

    stop(){
        console.log("stop");
    }

    // setBrand(brand){
    //     this.brandName = brand;
    // }
}

let myCar = new carCompany("bmw", 10);  //myCar is new object think of it like bmwCar is company and that template created new car that is myCar object
myCar.start();
myCar.stop();
console.log(myCar);

let lexus = new carCompany("tata", 24); //lexus is obj new car in company
console.log(lexus);

// myCar.setBrand("mt15");

