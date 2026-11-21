let companies = ["bloomberg", "Microsoft", "Uber", "Google", "IBM", "Netflix"];

console.log(companies);

// remove 
console.log(companies.shift());

// remove Uber and add Ola in its place 
companies.splice(2, 1, "Ola");
console.log(companies);

//add amazon at the end
companies.push("Amazon");
console.log(companies);
