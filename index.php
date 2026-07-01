<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mobile Number Search | Developer Zone</title>

<meta name="description" content="Professional Mobile Number Search Portal by Anurag Singh">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

/* ===========================
   PREMIUM GLASS CSS 
=========================== */

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

html{
scroll-behavior:smooth;
}

body{

background:#080b16;
overflow-x:hidden;
color:#fff;

}

.bg1{

position:fixed;
width:450px;
height:450px;
border-radius:50%;
background:#00e5ff;
filter:blur(180px);
left:-150px;
top:-100px;
opacity:.35;
z-index:-2;

}

.bg2{

position:fixed;
width:450px;
height:450px;
border-radius:50%;
background:#ff00b7;
filter:blur(180px);
right:-150px;
bottom:-120px;
opacity:.30;
z-index:-2;

}

header{

width:100%;
padding:20px 10%;
display:flex;
justify-content:space-between;
align-items:center;

backdrop-filter:blur(30px);

background:rgba(255,255,255,.05);

border-bottom:1px solid rgba(255,255,255,.08);

position:sticky;
top:0;

z-index:1000;

}

.logo{

font-size:25px;
font-weight:700;

display:flex;
align-items:center;
gap:12px;

}

.logo i{

color:#00e5ff;

}

nav{

display:flex;
gap:30px;

}

nav a{

text-decoration:none;

color:white;

font-weight:500;

transition:.4s;

}

nav a:hover{

color:#00e5ff;

}

.hero{

width:100%;

min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

padding:40px;

}

.glass{

width:100%;

max-width:700px;

padding:40px;

background:rgba(255,255,255,.08);

backdrop-filter:blur(35px);

border:1px solid rgba(255,255,255,.1);

border-radius:30px;

box-shadow:

0 15px 40px rgba(0,0,0,.35),

0 0 40px rgba(0,229,255,.10);

animation:fadeUp .8s;

}

.glass h1{

font-size:42px;

font-weight:700;

text-align:center;

margin-bottom:15px;

}

.glass p{

text-align:center;

opacity:.8;

line-height:28px;

margin-bottom:35px;

}

.search-box{

display:flex;

gap:15px;

margin-top:20px;

}

.search-box input{

flex:1;

padding:18px;

border:none;

outline:none;

border-radius:18px;

background:rgba(255,255,255,.09);

color:white;

font-size:17px;

}

.search-box input::placeholder{

color:#ddd;

}

.search-box button{

padding:18px 35px;

border:none;

border-radius:18px;

cursor:pointer;

font-size:16px;

font-weight:600;

background:linear-gradient(45deg,#00e5ff,#4facfe);

color:#fff;

transition:.35s;

}

.search-box button:hover{

transform:translateY(-3px);

box-shadow:

0 0 25px #00e5ff;

}

#loading{

margin-top:25px;

text-align:center;

font-size:18px;

font-weight:600;

}

#result{

margin-top:30px;

}

.card{

background:rgba(255,255,255,.08);

padding:20px;

border-radius:20px;

margin-top:20px;

border:1px solid rgba(255,255,255,.08);

animation:fadeUp .5s;

}

.card h3{

margin-bottom:15px;

color:#00e5ff;

}

.card p{

margin:10px 0;

text-align:left;

}

.socials{

display:flex;

justify-content:center;

gap:20px;

flex-wrap:wrap;

margin-top:30px;

}

.socials a{

padding:15px 28px;

text-decoration:none;

color:white;

border-radius:15px;

background:rgba(255,255,255,.08);

transition:.35s;

}

.socials a:hover{

background:#00e5ff;

transform:translateY(-4px);

}

footer{

padding:35px;

text-align:center;

opacity:.7;

font-size:15px;

}

@keyframes fadeUp{

0%{

opacity:0;

transform:translateY(40px);

}

100%{

opacity:1;

transform:translateY(0);

}

}

@media(max-width:768px){

header{

padding:20px;

}

nav{

display:none;

}

.glass{

padding:25px;

}

.glass h1{

font-size:30px;

}

.search-box{

flex-direction:column;

}

.search-box button{

width:100%;

}

.socials{

flex-direction:column;

}

.socials a{

text-align:center;

}

}
</style>

</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<!--================ HEADER =================-->

<header>

<div class="logo">

<i class="fa-solid fa-database"></i>

<span>Developer Zone</span>

</div>

<nav>

<a href="#">Home</a>

<a href="#about">About</a>

<a href="#contact">Contact</a>

</nav>

</header>

<!--================ HERO =================-->

<section class="hero">

<div class="glass">

<h1>

Mobile Number Search

</h1>

<p>

Search Mobile Number From Database Instantly.

Powered By

<b>Anurag Singh</b>

</p>

<div class="search-box">

<input

type="text"

id="mobile"

placeholder="Enter Mobile Number">

<button id="searchBtn">

<i class="fa-solid fa-magnifying-glass"></i>

Search

</button>

</div>

<div id="loading"></div>

<div id="result"></div>

</div>

</section>

<!--================ ABOUT =================-->

<section id="about">

<div class="glass">

<h2>

About Developer

</h2>

<p>

Developer Name :

<b>Anurag Singh</b>

</p>

<p>

This website is specially designed for searching mobile number details quickly using MySQL Database.

Fast, Secure and Professional.

</p>

</div>

</section>

<script>


// ================================
// PREMIUM AJAX SEARCH
// ================================

const btn = document.getElementById("searchBtn");
const input = document.getElementById("mobile");
const result = document.getElementById("result");
const loading = document.getElementById("loading");

btn.addEventListener("click", search);

input.addEventListener("keypress", function(e){
    if(e.key==="Enter"){
        search();
    }
});

async function search(){

    let mobile=input.value.trim();

    if(mobile==""){
        alert("Please Enter Mobile Number");
        input.focus();
        return;
    }

    loading.innerHTML="⏳ Searching...";
    result.innerHTML="";

    const formData=new FormData();
    formData.append("mobile",mobile);

    try{

        const response=await fetch("search.php",{
            method:"POST",
            body:formData
        });

        const data=await response.json();

        loading.innerHTML="";

        if(data.length==0){

            result.innerHTML=`
            <div class="card">
            <h3 style="color:red;">
            Number Not Found
            </h3>
            </div>
            `;

            return;

        }

        let html="";

        data.forEach(item=>{

html+=`

<div class="card">

<h3>${item.name}</h3>

<p><b>📱 Mobile :</b> ${item.mobile}</p>

<p><b>🏠 Address :</b> ${item.address}</p>

<p><b>📮 Pincode :</b> ${item.pincode}</p>

<p><b>🌍 City :</b> ${item.city}</p>

<button onclick="copyData(this)"
data-name="${item.name}"
data-mobile="${item.mobile}"
data-address="${item.address}"
data-pincode="${item.pincode}"
data-city="${item.city}">

📋 Copy Details

</button>

</div>

`;

        });

        result.innerHTML=html;

    }

    catch(error){

        loading.innerHTML="";

        result.innerHTML=`
        <div class="card">
        <h3 style="color:red;">
        Server Error
        </h3>
        </div>
        `;

    }

}

function copyData(btn){

let text=

`Name : ${btn.dataset.name}

Mobile : ${btn.dataset.mobile}

Address : ${btn.dataset.address}

Pincode : ${btn.dataset.pincode}

City : ${btn.dataset.city}`;

navigator.clipboard.writeText(text);

btn.innerHTML="✅ Copied";

setTimeout(()=>{

btn.innerHTML="📋 Copy Details";

},2000);

}
</script>
<!-- ==========================
 PREMIUM FOOTER
=========================== -->

<section class="glass" style="margin:40px auto;max-width:900px;text-align:center;">

<h2>Developer Information</h2>

<p style="margin-top:15px;">
Developed with ❤️ by <b>Anurag Singh</b>
</p>

<div class="socials">

<a href="https://t.me/Developer_NovaG" target="_blank">
<i class="fab fa-telegram"></i>
Telegram
</a>

<a href="https://instagram.com/anuragkumarsinghofficial" target="_blank">
<i class="fab fa-instagram"></i>
Instagram
</a>

<a href="#">
<i class="fab fa-youtube"></i>
Developer Zone
</a>

</div>

</section>

<footer>

<p>

© 2026 Developer Zone

</p>

<p>

Designed & Developed By

<b style="color:#00e5ff;">
Anurag Singh
</b>

</p>

</footer>

<script>

setInterval(()=>{

document.title="🔍 Mobile Search | Developer Zone";

},2000);

</script>
</body>
</html>