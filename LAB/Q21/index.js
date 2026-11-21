//21. Write a JavaScript function to get the weekend date

const date = new Date();

const today = date.getDay();

let remain = 6 - today;

const weekend = new Date(date);

weekend.setDate(date.getDate() + remain);

if (today != 6) {
    console.log(remain + " day remaining for weekend");
    console.log("Weekend date:", weekend.toDateString());
}