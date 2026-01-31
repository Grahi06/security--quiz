<?php
// ===== BACKEND (Hidden Logging) =====
date_default_timezone_set("Asia/Kolkata");

$ip = $_SERVER['REMOTE_ADDR'];
$time = date("d-m-Y h:i:s A");

$response = @file_get_contents("https://ipinfo.io/{$ip}/json");
$data = $response ? json_decode($response, true) : [];

$country = $data['country'] ?? "Unknown";
$region  = $data['region'] ?? "Unknown";
$city    = $data['city'] ?? "Unknown";
$isp     = $data['org'] ?? "Unknown";
$loc     = $data['loc'] ?? "";

$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? "Unknown";
$map_link = $loc ? "https://www.google.com/maps?q=$loc" : "Unknown";

$log  = "====================\n";
$log .= "Time : $time\n";
$log .= "IP : $ip\n";
$log .= "Location : $city, $region, $country\n";
$log .= "ISP : $isp\n";
$log .= "Browser : $user_agent\n";
$log .= "Map Link : $map_link\n";
$log .= "====================\n\n";

file_put_contents("log.txt", $log, FILE_APPEND);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Security Quiz</title>

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: white;
            text-align: center;
        }
        .quiz-box {
            background: #1e293b;
            padding: 20px;
            width: 450px;
            margin: 50px auto;
            border-radius: 10px;
        }
        .option-label {
            display: block;
            background: #1e40af;
            margin: 8px 0;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            text-align: left;
        }
        .selected { background: #2563eb; }

        .next, .start {
            margin-top: 15px;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .next { background: #22c55e; }
        .start { background: #facc15; color: black; }

        img { width: 200px; margin-top: 15px; }
    </style>
</head>

<body>

<div class="quiz-box" id="quiz">
    <h2>Welcome to the Security Awareness Quiz!</h2>
    <button class="start" onclick="startQuiz()">Start Quiz</button>
</div>

<script>
let questions = [
    { q: "What is phishing?", options: ["Cyber attack via email","Type of fishing","Computer virus"], answer: 0 },
    { q: "Which is a strong password?", options: ["123456","password","P@ssw0rd!23"], answer: 2 },
    { q: "Which one is safe?", options: ["Clicking unknown links","Using antivirus","Sharing OTP"], answer: 1 },
    { q: "What protects online accounts?", options: ["Same password","Enable 2FA","Share passwords"], answer: 1 },
    { q: "Unknown email with link?", options: ["Click it","Delete or verify","Forward"], answer: 1 },
    { q: "What is ransomware?", options: ["Locks files for money","Harmless virus","Hardware"], answer: 0 },
    { q: "Public Wi-Fi safe if you:", options: ["Avoid sensitive login","Use banking app","Share files"], answer: 0 },
    { q: "Phishing example?", options: ["Fake reset email","Normal bank mail","Newsletter"], answer: 0 },
    { q: "Best password practice?", options: ["Short","Long & unique","Birthdate"], answer: 1 },
    { q: "Update software?", options: ["Never","Regularly","Only when broken"], answer: 1 }
];

let current = 0;
let score = 0;
let timer;
let timeLeft;

function startQuiz() {
    current = 0;
    score = 0;
    loadQuestion();
}

function startTimer() {
    timeLeft = 15;
    document.getElementById("timer").innerText = "Time Left: " + timeLeft + "s";

    timer = setInterval(() => {
        timeLeft--;
        document.getElementById("timer").innerText = "Time Left: " + timeLeft + "s";

        if (timeLeft <= 0) {
            clearInterval(timer);
            nextQuestion();
        }
    }, 1000);
}

function stopTimer() {
    clearInterval(timer);
}

function loadQuestion() {
    let quiz = document.getElementById("quiz");

    quiz.innerHTML = `
        <h2>${questions[current].q}</h2>
        <div id="timer"></div>
        <form id="optionsForm"></form>
        <button class="next" id="nextBtn" disabled>Next</button>
    `;

    let form = document.getElementById("optionsForm");

    questions[current].options.forEach((opt, i) => {
        let label = document.createElement("label");
        label.className = "option-label";
        label.innerHTML = `<input type="radio" name="option" value="${i}"> ${opt}`;

        label.onclick = () => {
            stopTimer();
            let labels = document.querySelectorAll(".option-label");
            labels.forEach(l => l.style.background = "#1e40af");

            if (i === questions[current].answer) {
                label.style.background = "#22c55e";
                score++;
            } else {
                label.style.background = "#dc2626";
                labels[questions[current].answer].style.background = "#22c55e";
            }

            setTimeout(nextQuestion, 1200);
        };

        form.appendChild(label);
    });

    startTimer();
}

function nextQuestion() {
    stopTimer();
    current++;

    if (current < questions.length) {
        loadQuestion();
    } else {
        showResult();
    }
}

function showResult() {
    document.getElementById("quiz").innerHTML = `
        <h2>Quiz Completed!</h2>
        <h3>Your Score: ${score} / ${questions.length}</h3>
        <img src="hack.png">
        <p>${score >= 5 ? "Good Security Awareness 👍" : "Learn More About Cybersecurity ⚠️"}</p>
        <button class="start" onclick="startQuiz()">Retry Quiz</button>
    `;
}
</script>

</body>
</html>
