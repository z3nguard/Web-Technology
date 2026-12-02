
let playerScore = 0;
let computerScore = 0;
let currentRound = 1;

function getComputerChoice() {
    let choices = ["Rock", "Paper", "Scissors"];
    let randomIndex = Math.floor(Math.random() * 3);

    return choices[randomIndex];
}

function determineWinner(player, computer) {

    if (player === computer) {
        return "Draw";
    }

    else if (
        (player === "Rock" && computer === "Scissors") ||
        (player === "Scissors" && computer === "Paper") ||
        (player === "Paper" && computer === "Rock")
    ) {
        return "Player";
    }

    else {
        return "Computer";
    }
}

function playRound(player) {

    if (playerScore === 2 || computerScore === 2) {
        return;
    }

    let computer = getComputerChoice();

    let winner = determineWinner(player, computer);

    document.getElementById("playerChoice").innerText =
        "You chose: " + player;

    document.getElementById("computerChoice").innerText =
        "Computer chose: " + computer;

    if (winner === "Player") {
        playerScore++;
        document.getElementById("result").innerText = "You won this round!";
    }

    else if (winner === "Computer") {
        computerScore++;
        document.getElementById("result").innerText = "Computer won this round!";
    }

    else {
        document.getElementById("result").innerText = "It's a Draw!";
    }

    document.getElementById("playerScore").innerText = playerScore;
    document.getElementById("computerScore").innerText = computerScore;

    if (playerScore === 2 || computerScore === 2) {
        endMatch();
    }

    else {
        currentRound++;
        document.getElementById("round").innerText =
            "Round " + currentRound;
    }
}

function endMatch() {

    let buttons = document.querySelectorAll(".buttons button");

    buttons.forEach(function(button) {
        button.disabled = true;
    });

    if (playerScore === 2) {
        document.getElementById("result").innerText =
            "Congratulations! You won the match!";
    }

    else {
        document.getElementById("result").innerText =
            "Computer won the match!";
    }

    document.getElementById("round").innerText = "Match Finished!";

    document.getElementById("restart").style.display = "inline-block";
}

function playMatch() {

    playerScore = 0;
    computerScore = 0;
    currentRound = 1;

    document.getElementById("playerScore").innerText = 0;
    document.getElementById("computerScore").innerText = 0;

    document.getElementById("round").innerText = "Round 1";

    document.getElementById("playerChoice").innerText = "You chose: -";
    document.getElementById("computerChoice").innerText = "Computer chose: -";

    document.getElementById("result").innerText =
        "Waiting for your move...";

    let buttons = document.querySelectorAll(".buttons button");

    buttons.forEach(function(button) {
        button.disabled = false;
    });

    document.getElementById("restart").style.display = "none";
}

playMatch();
