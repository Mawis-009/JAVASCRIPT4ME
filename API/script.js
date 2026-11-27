const URL = "https://dummyjson.com/products";
const para = document.querySelector("#para");
const btn = document.querySelector("#btn");



const getProducts = async () => {
    const response = await fetch(URL);
    const data = await response.json();

    console.log(data.products[0].title);
    para.innerText = data.products[5].title;
};

// getProducts();

btn.addEventListener("click", getProducts);
