<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Happy Birthday ❤️</title>

<style>
body {
    margin: 0;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background: radial-gradient(circle at top, #ffafbd, #ffc3a0);
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    overflow: hidden;
    color: white;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.18);
    padding: 40px;
    border-radius: 24px;
    backdrop-filter: blur(14px);
    max-width: 360px;
    box-shadow: 0 0 40px rgba(255,100,150,0.6);
    opacity: 0;
    transform: translateY(50px);
}

/* TEXT */
h1 { font-size: 2.4em; margin-bottom: 10px; }
h2 { margin-top: 0; }
p { line-height: 1.7; font-size: 1.05em; }

button {
    margin-top: 25px;
    padding: 14px 28px;
    border: none;
    border-radius: 30px;
    background: linear-gradient(45deg, #ff5e8e, #ff87ab);
    color: white;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 0 15px rgba(255,100,150,0.8);
}

/* ATI */
.heart, .sparkle, .star {
    position: absolute;
    animation: float 6s linear infinite;
    opacity: 0.8;
}
.heart {
    width: 18px;
    height: 18px;
    background: #ff3b6f;
    transform: rotate(45deg);
}
.heart::before, .heart::after {
    content: '';
    width: 18px;
    height: 18px;
    background: #ff3b6f;
    border-radius: 50%;
    position: absolute;
}
.heart::before { top: -9px; left: 0; }
.heart::after { left: -9px; top: 0; }

/* SPARKLE */
.sparkle {
    width: 6px;
    height: 6px;
    background: white;
    border-radius: 50%;
    box-shadow: 0 0 10px white;
    animation-duration: 4s;
}

/* STAR */
.star {
    width: 0;
    height: 0;
    border-left: 6px solid transparent;
    border-right: 6px solid transparent;
    border-bottom: 12px solid #fff5c3;
    animation-duration: 7s;
}

/* ANIMASI */
@keyframes float { from {transform: translateY(110vh) rotate(0deg);} to {transform: translateY(-130vh) rotate(360deg);} }
@keyframes slideUp { from {opacity:0; transform:translateY(80px);} to {opacity:1; transform:translateY(0);} }
@keyframes pulseText { 0%{transform:scale(1);} 50%{transform:scale(1.06);} 100%{transform:scale(1);} }

@media (max-width: 768px) {
    .card { animation: slideUp 1.8s ease forwards; }
    h1,h2 { animation: pulseText 2s infinite; }
}
</style>
</head>

<body>

<div class="card" id="card">
    <h1>Happy Birthday ❤️</h1>
    <h2>Jenengmu</h2>
    <p>
        Dina iki ora mung spesial,  
        nanging uga bukti yen donya luwih ayu mergo kowe ana.  
        <br><br>
        Mugo kabeh impenmu dadi nyata 🤍
    </p>
    <button onclick="love()">Klik aku 💌</button>
</div>

<script>
function love(){alert("Aku tresna kowe. Saben dina, saklawase ❤️");}

// DETEKSI HP
let isHP = window.innerWidth < 768;

// ATI, SPARKLE, STAR
let heartCount = isHP?45:30;
let sparkleCount = isHP?35:20;
let starCount = isHP?25:15;

for(let i=0;i<heartCount;i++){
    let h=document.createElement("div"); h.className="heart";
    h.style.left=Math.random()*100+"vw";
    h.style.animationDuration=(4+Math.random()*4)+"s";
    document.body.appendChild(h);
}
for(let i=0;i<sparkleCount;i++){
    let s=document.createElement("div"); s.className="sparkle";
    s.style.left=Math.random()*100+"vw";
    s.style.animationDuration=(3+Math.random()*3)+"s";
    document.body.appendChild(s);
}
for(let i=0;i<starCount;i++){
    let st=document.createElement("div"); st.className="star";
    st.style.left=Math.random()*100+"vw";
    st.style.animationDuration=(5+Math.random()*4)+"s";
    document.body.appendChild(st);
}

// CARD muncul smooth pas HP / desktop
window.onload = ()=>{
    let card = document.getElementById("card");
    card.style.opacity=1;
    card.style.transform="translateY(0)";
};
</script>

</body>
</html>
