
// 1. Score variables
let userScore = 0;
let comScore = 0;


// 2. Computer choice generation
const genCompChoice = () => {

    // Available choices
    const options = ['rock', 'paper', 'sissors'];

    // Generate random index (0, 1, or 2)
    const randomIdx = Math.floor(Math.random() * 3);

    // Return randomly selected choice
    return options[randomIdx];
};


// 3. Select all choice elements
const choices = document.querySelectorAll(".choice");
const msg = document.querySelector("#msg");
const uScore = document.querySelector("#userScore");
const cScore = document.querySelector("#computerScore");






// 4. Game result functions
const draw = () => {
    console.log("Game is draw");
    msg.innerText = "Game is draw";
};

const showWinner = (x) => {
    if (x) {
        console.log("You win");
        msg.innerText = "you win";
        userScore++;
        uScore.innerText = userScore;
        
    } else {
        console.log("You lose");
        msg.innerText = "you lose";
        comScore++;
        cScore.innerText = comScore;
    }
};


// 5. Main game logic
const playGame = (userChoice) => {

    console.log("User choice = ", userChoice);

    // Generate computer choice
    const compchoice = genCompChoice();
    console.log("Computer choice = ", compchoice);

    // Check if both choices are same
    if (userChoice === compchoice) {
        draw();

    } else {
        let userWin = true;

        // Check winning conditions
        if (userChoice === "rock") {
            userWin = compchoice === "paper" ? false : true;

        } else if (userChoice === "paper") {
            userWin = compchoice === "sissors" ? false : true;

        } else {
            userWin = compchoice === "rock" ? false : true;
        }

        // Display game result
        showWinner(userWin);
    }
};


// 6. Event listeners (start game)
choices.forEach((choice) => {

    choice.addEventListener("click", () => {

        // Get clicked element's ID
        const userChoice = choice.getAttribute("id");

        // Start game
        playGame(userChoice);
    });
});