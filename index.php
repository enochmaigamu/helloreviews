
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hello Reviews | Real Voices. Smarter Choices.</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
:root {
  --bg:#f6f5fb;--card:#fff;--soft:#f0edfa;--ink:#211e3b;
  --muted:#77738f;--line:#e9e6f2;--purple:#7057e8;
  --green:#16845b;--red:#c34f61;--gold:#f4b942;
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:"DM Sans",sans-serif;line-height:1.6}
body.dark{--bg:#12111f;--card:#1d1b30;--soft:#292640;--ink:#f4f1ff;--muted:#aaa5c2;--line:#35314c;--green:#69d6a6;--red:#ff8994;--gold:#ffd071}
button,input,select,textarea{font:inherit}
button{cursor:pointer}
.container{width:min(1160px,calc(100% - 30px));margin:auto}
nav{height:75px;display:flex;align-items:center;justify-content:space-between}
.logo{font:800 1.4rem Manrope,sans-serif;letter-spacing:-1px}
.logo span{color:var(--purple)}
.logo i{color:white;background:var(--purple);padding:10px;border-radius:12px;margin-right:7px}
.nav-actions{display:flex;gap:10px;align-items:center}
.btn{border:0;background:var(--purple);color:white;padding:11px 17px;border-radius:12px;font-weight:700}
.btn:hover{background:#5138c8}
.icon-btn{width:42px;height:42px;border:1px solid var(--line);border-radius:12px;background:var(--card);color:var(--ink)}
.hero{position:relative;overflow:hidden;padding:65px 45px;border-radius:28px;color:white;background:radial-gradient(circle at 90% 10%,#9a87ff,transparent 30%),linear-gradient(120deg,#1c1a40,#5845b5);box-shadow:0 25px 60px #30266d25}
.eyebrow{display:inline-block;border:1px solid #ffffff55;padding:7px 13px;border-radius:30px;color:#eee9ff;font-size:.72rem;text-transform:uppercase;letter-spacing:2px}
.hero h1{font:800 clamp(2.8rem,7vw,5.4rem)/1.05 Manrope;margin:22px 0 14px;letter-spacing:-4px}
.hero h1 span{color:#c9c0ff}
.hero p{max-width:600px;color:#e2def7}
.hero-buttons{display:flex;gap:12px;flex-wrap:wrap;margin-top:25px}
.hero .btn{background:white;color:#4935b5}
.hero .outline{background:#ffffff20;color:white;border:1px solid #ffffff55}
.metrics{display:flex;flex-wrap:wrap;gap:12px;margin-top:32px}
.metric{padding:12px 16px;border:1px solid #ffffff38;border-radius:14px;background:#ffffff15;min-width:140px}
.metric strong{display:block;font:800 1.15rem Manrope}
.metric small{color:#ddd7f5}
.about{display:grid;grid-template-columns:1.5fr 1fr;gap:18px;margin:22px 0 45px}
.panel{padding:25px;background:var(--card);border:1px solid var(--line);border-radius:20px}
.kicker{color:var(--purple);font-size:.72rem;font-weight:800;letter-spacing:2px;text-transform:uppercase}
.about h2,.section-title{font:800 2rem Manrope;letter-spacing:-1px;margin:8px 0}
.about h2 span{color:var(--purple)}
.about p{color:var(--muted)}
.stats{display:grid;grid-template-columns:1fr 1fr;gap:20px;align-content:center}
.stat{display:flex;align-items:center;gap:12px}
.stat i{background:var(--soft);color:var(--purple);padding:13px;border-radius:12px}
.stat strong{display:block;font:800 1.2rem Manrope}
.stat small{color:var(--muted)}
.section-head{display:flex;align-items:end;justify-content:space-between;gap:12px;margin-bottom:16px}
.section-head p{color:var(--muted);font-size:.85rem}
.toolbar{padding:16px;background:var(--card);border:1px solid var(--line);border-radius:17px;margin-bottom:17px}
.toolbar-top{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.average{font-weight:800;background:var(--ink);color:var(--card);padding:3px 9px;border-radius:7px}
.stars{color:var(--gold)}
.controls{display:grid;grid-template-columns:1.5fr 1fr 1fr;gap:10px;margin-top:15px}
.controls input,.controls select{width:100%;height:44px;padding:0 12px;border:1px solid var(--line);border-radius:11px;background:var(--bg);color:var(--ink)}
.filters{display:flex;gap:7px;flex-wrap:wrap;margin-top:13px;align-items:center}
.pill{padding:7px 12px;border:1px solid var(--line);border-radius:25px;background:var(--card);color:var(--muted);font-size:.78rem}
.pill.active{background:var(--purple);color:white;border-color:var(--purple)}
.results{display:flex;justify-content:space-between;color:var(--muted);font-size:.8rem;margin:14px 2px}
.review-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:15px}
.review{display:flex;flex-direction:column;padding:19px;background:var(--card);border:1px solid var(--line);border-radius:18px;transition:.2s}
.review:hover{transform:translateY(-4px);box-shadow:0 15px 35px #30266d15}
.person{display:flex;align-items:center;gap:10px}
.avatar{width:43px;height:43px;display:grid;place-items:center;background:var(--soft);color:var(--purple);border-radius:13px;font-weight:800}
.person-info{flex:1;min-width:0}
.person-info strong{display:block}
.person-info small{color:var(--muted)}
.save{border:0;background:none;color:var(--muted);font-size:1.1rem}
.save.saved{color:#e45e88}
.product{padding:8px 10px;margin:14px 0 9px;background:var(--soft);color:var(--purple);border-radius:9px;font-size:.78rem;font-weight:700}
.rating{color:var(--gold);font-size:.85rem}
.rating small{color:var(--muted)}
.review h3{font:800 1rem Manrope;margin:9px 0 5px}
.review p{font-size:.84rem;color:var(--muted);line-height:1.7;flex:1}
.review-footer{display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--line);padding-top:12px;font-size:.74rem;color:var(--muted)}
.sentiment{padding:4px 8px;border-radius:20px;font-weight:700}
.positive{background:#e4f7ed;color:var(--green)}
.critical{background:#fff0f1;color:var(--red)}
.actions{display:flex;gap:14px;margin-top:12px}
.action{border:0;background:none;color:var(--muted);font-size:.76rem}
.action:hover{color:var(--purple)}
.empty{text-align:center;padding:40px;background:var(--card);border-radius:18px;color:var(--muted);display:none}
.pagination{text-align:center;margin:25px 0}
.page{padding:8px 13px;border:1px solid var(--line);border-radius:9px;background:var(--card);color:var(--ink);margin:3px}
.page.active{background:var(--purple);color:white}
.cta{display:flex;justify-content:space-between;align-items:center;gap:15px;padding:25px;margin:35px 0;background:var(--soft);border-radius:20px}
.cta h2{margin:0;font:800 1.4rem Manrope}
.cta p{margin:5px 0;color:var(--muted)}
footer{text-align:center;padding:25px;border-top:1px solid var(--line);color:var(--muted);font-size:.8rem}
.modal-bg{display:none;position:fixed;inset:0;background:#17142eaa;z-index:10;align-items:center;justify-content:center;padding:15px}
.modal-bg.open{display:flex}
.modal{width:min(540px,100%);max-height:90vh;overflow:auto;background:var(--card);border-radius:20px;padding:23px}
.modal-head{display:flex;justify-content:space-between;align-items:center}
.modal-head h2{font:800 1.3rem Manrope}
.close{border:0;background:var(--soft);color:var(--ink);padding:9px;border-radius:9px}
.form-group{margin:12px 0}
.form-group label{display:block;font-weight:700;font-size:.8rem;margin-bottom:5px}
.form-control{width:100%;padding:11px;border:1px solid var(--line);border-radius:10px;background:var(--bg);color:var(--ink)}
textarea.form-control{min-height:100px;resize:vertical}
.rating-picker button{border:0;background:none;color:#c9c4d8;font-size:1.7rem}
.rating-picker button.selected{color:var(--gold)}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:17px}
.toast{position:fixed;bottom:20px;left:50%;transform:translateX(-50%);padding:12px 18px;border-radius:12px;background:#211e3b;color:white;display:none;z-index:20}
.toast.show{display:block}
@media(max-width:850px){.review-grid{grid-template-columns:repeat(2,1fr)}.about{grid-template-columns:1fr}}
@media(max-width:600px){.container{width:calc(100% - 22px)}.hero{padding:35px 22px}.hero h1{letter-spacing:-2px}.controls{grid-template-columns:1fr 1fr}.controls input{grid-column:1/-1}.review-grid{grid-template-columns:1fr}.section-head{display:block}.cta{display:block}.cta .btn{margin-top:12px;width:100%}.stats{grid-template-columns:1fr 1fr}}
</style>
</head>
<body>
<div class="container">
<nav>
  <div class="logo"><i class="fa-solid fa-comment-dots"></i>hello<span>reviews</span></div>
  <div class="nav-actions">
    <button class="icon-btn" id="theme" aria-label="Toggle theme"><i class="fa-solid fa-moon"></i></button>
    <button class="btn" onclick="openForm()">Write a review</button>
  </div>
</nav>

<header class="hero">
  <span class="eyebrow">The independent review community</span>
  <h1>Real voices.<br><span>Smarter choices.</span></h1>
  <p>Before you choose, hear from people who have been there. Explore honest experiences, discover trusted favourites and share your own story.</p>
  <div class="hero-buttons">
    <a class="btn" href="#reviews"><i class="fa-solid fa-magnifying-glass"></i> Explore reviews</a>
    <button class="btn outline" onclick="openForm()">Share your experience</button>
  </div>
  <div class="metrics">
    <div class="metric"><strong id="heroAvg">—</strong><small>Community rating</small></div>
    <div class="metric"><strong id="heroCount">0</strong><small>Published reviews</small></div>
    <div class="metric"><strong>Real stories</strong><small>People-powered insights</small></div>
  </div>
</header>

<section class="about" id="about">
  <div class="panel">
    <span class="kicker">Why Hello Reviews</span>
    <h2>Good decisions start with <span>honest conversations.</span></h2>
    <p>Read positive experiences, learn from critical feedback and help others make informed choices. Every review is a perspective worth considering.</p>
  </div>
  <div class="panel stats">
    <div class="stat"><i class="fa-solid fa-comments"></i><div><strong id="statReviews">0</strong><small>Reviews shared</small></div></div>
    <div class="stat"><i class="fa-solid fa-box"></i><div><strong id="statProducts">0</strong><small>Products reviewed</small></div></div>
    <div class="stat"><i class="fa-solid fa-thumbs-up"></i><div><strong id="statHelpful">0</strong><small>Helpful votes</small></div></div>
    <div class="stat"><i class="fa-solid fa-star"></i><div><strong id="statAverage">—</strong><small>Average rating</small></div></div>
  </div>
</section>

<main id="reviews">
  <div class="section-head">
    <div><span class="kicker">From the community</span><h2 class="section-title">Find your next confident choice</h2></div>
    <p>Search, compare and learn from real experiences.</p>
  </div>
  <section class="toolbar">
    <div class="toolbar-top">
      <div><span class="stars">★★★★★</span> <span class="average" id="average">—</span> <small id="total" class="muted">0 reviews</small></div>
      <button class="btn" onclick="openForm()">+ Add review</button>
    </div>
    <div class="controls">
      <input type="search" id="search" placeholder="Search reviews, products or people...">
      <select id="category">
        <option value="all">All categories</option>
        <option>Technology</option><option>Home & Living</option>
        <option>Fashion & Outdoors</option><option>Food & Lifestyle</option><option>Services</option>
      </select>
      <select id="sort">
        <option value="newest">Newest first</option>
        <option value="highest">Highest rated</option>
        <option value="lowest">Lowest rated</option>
        <option value="helpful">Most helpful</option>
      </select>
    </div>
    <div class="filters">
      <b>Sentiment:</b>
      <button class="pill active" data-sentiment="all">All</button>
      <button class="pill" data-sentiment="good">Positive</button>
      <button class="pill" data-sentiment="bad">Critical</button>
      <b>Rating:</b>
      <button class="pill active" data-rating="all">Any</button>
      <button class="pill" data-rating="5">5 ★</button>
      <button class="pill" data-rating="4">4 ★</button>
      <button class="pill" data-rating="3">3 ★</button>
      <button class="pill" data-rating="2">2 ★</button>
      <button class="pill" data-rating="1">1 ★</button>
    </div>
  </section>
  <div class="results"><span id="results">Showing reviews</span><button class="action" id="clear">Clear filters</button></div>
  <div class="review-grid" id="grid"></div>
  <div class="empty" id="empty">No reviews found. Try changing your search or filters.</div>
  <div class="pagination" id="pages"></div>
</main>

<section class="cta">
  <div><h2>Your experience could help someone.</h2><p>Share what worked, what didn't and what others should know.</p></div>
  <button class="btn" onclick="openForm()">Write your review</button>
</section>
<footer>Made with <i class="fa-solid fa-heart"></i> for honest experiences · Hello Reviews <span id="year"></span></footer>
</div>

<div class="modal-bg" id="modal">
  <form class="modal" id="form">
    <div class="modal-head"><h2>Share your experience</h2><button type="button" class="close" onclick="closeForm()">✕</button></div>
    <div class="form-group"><label>Your name</label><input class="form-control" id="name" required maxlength="50"></div>
    <div class="form-group"><label>Product or service</label><input class="form-control" id="product" required maxlength="80"></div>
    <div class="form-group"><label>Category</label><select class="form-control" id="reviewCategory" required><option value="">Choose category</option><option>Technology</option><option>Home & Living</option><option>Fashion & Outdoors</option><option>Food & Lifestyle</option><option>Services</option></select></div>
    <div class="form-group"><label>Your rating</label><div class="rating-picker" id="picker">
      <button type="button" data-star="1">★</button><button type="button" data-star="2">★</button><button type="button" data-star="3">★</button><button type="button" data-star="4">★</button><button type="button" data-star="5">★</button>
    </div><small id="ratingHint">Select 1 to 5 stars.</small></div>
    <div class="form-group"><label>Review headline</label><input class="form-control" id="title" required maxlength="80"></div>
    <div class="form-group"><label>Your review</label><textarea class="form-control" id="text" required minlength="20" maxlength="700"></textarea></div>
    <div class="form-actions"><button type="button" class="btn" style="background:#888" onclick="closeForm()">Cancel</button><button class="btn" type="submit">Publish review</button></div>
  </form>
</div>
<div class="toast" id="toast"></div>

<script>
const KEY="helloReviewsCreative";
const starter=[
{id:"s1",name:"Maya Chen",product:"AeroPress coffee maker",category:"Food & Lifestyle",rating:5,title:"A brilliant coffee companion",text:"Makes the smoothest coffee I have ever had at home. Easy to clean and worth every penny.",date:"2026-12-09",helpful:18},
{id:"s2",name:"David Okafor",product:"SonicPro wireless earbuds",category:"Technology",rating:2,title:"Sound is fine, durability is not",text:"The left earbud started crackling after two weeks. I expected better build quality.",date:"2026-12-08",helpful:7},
{id:"s3",name:"Elena Rossi",product:"Lumina desk lamp",category:"Home & Living",rating:5,title:"Beautiful and practical",text:"Adjustable warmth and brightness. The design is minimal and elegant. Totally recommend.",date:"2026-12-07",helpful:14},
{id:"s4",name:"James Park",product:"TrailMaster hiking boots",category:"Fashion & Outdoors",rating:4,title:"Comfortable from day one",text:"Comfortable right out of the box. Went on a long hike with no blisters. Great purchase.",date:"2026-12-06",helpful:11},
{id:"s5",name:"Zara Ali",product:"BrewMaster kettle",category:"Home & Living",rating:1,title:"Stopped working too soon",text:"Stopped heating after three weeks. Customer service was helpful but quality control needs work.",date:"2026-12-05",helpful:9},
{id:"s6",name:"Tom Becker",product:"FlexGrip phone stand",category:"Technology",rating:3,title:"Useful, but could be sturdier",text:"Does the job, but the hinge is loose. For the price it is fine, but I expected more.",date:"2026-12-04",helpful:5},
{id:"s7",name:"Nina Voss",product:"PureAir purifier",category:"Home & Living",rating:5,title:"A noticeable difference",text:"Quiet operation, sleek look and a useful filter. It has been a great purchase for our home.",date:"2026-12-03",helpful:21},
{id:"s8",name:"Carlos Mendez",product:"VoltEdge power bank",category:"Technology",rating:2,title:"Runs warm and charges slowly",text:"Charges slowly and gets quite warm. It works, but I expected faster charging for the price.",date:"2026-12-02",helpful:4},
{id:"s9",name:"Priya Nair",product:"SnackBox lunch container",category:"Food & Lifestyle",rating:5,title:"Simple and genuinely useful",text:"Leak-proof, easy to clean and perfect for portion control. Love it!",date:"2026-12-01",helpful:13}
];

let reviews=JSON.parse(localStorage.getItem(KEY)||"null")||starter;
let votes=JSON.parse(localStorage.getItem(KEY+"_votes")||"[]");
let saved=JSON.parse(localStorage.getItem(KEY+"_saved")||"[]");
let state={search:"",category:"all",sentiment:"all",rating:"all",sort:"newest",page:1,size:6,stars:0};

const $=id=>document.getElementById(id);
const store=()=>localStorage.setItem(KEY,JSON.stringify(reviews));
const safe=s=>String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const average=()=>reviews.length?(reviews.reduce((a,r)=>a+Number(r.rating),0)/reviews.length).toFixed(1):"—";
function notify(message){$("toast").textContent=message;$("toast").classList.add("show");setTimeout(()=>$("toast").classList.remove("show"),2500)}
function stats(){
  let avg=average(),helpful=reviews.reduce((n,r)=>n+Number(r.helpful||0),0);
  $("heroAvg").textContent=avg;$("heroCount").textContent=reviews.length;
  $("statReviews").textContent=reviews.length;
  $("statProducts").textContent=new Set(reviews.map(r=>r.product.toLowerCase())).size;
  $("statHelpful").textContent=helpful;$("statAverage").textContent=avg;
  $("average").textContent=avg;$("total").textContent=reviews.length+" reviews";
}
function filtered(){
  let list=[...reviews],q=state.search.toLowerCase();
  if(q)list=list.filter(r=>[r.name,r.product,r.category,r.title,r.text].some(x=>String(x).toLowerCase().includes(q)));
  if(state.category!=="all")list=list.filter(r=>r.category===state.category);
  if(state.sentiment==="good")list=list.filter(r=>r.rating>=4);
  if(state.sentiment==="bad")list=list.filter(r=>r.rating<=2);
  if(state.rating!=="all")list=list.filter(r=>r.rating===Number(state.rating));
  if(state.sort==="highest")list.sort((a,b)=>b.rating-a.rating);
  if(state.sort==="lowest")list.sort((a,b)=>a.rating-b.rating);
  if(state.sort==="helpful")list.sort((a,b)=>b.helpful-a.helpful);
  if(state.sort==="newest")list.sort((a,b)=>new Date(b.date)-new Date(a.date));
  return list;
}
function render(){
  let list=filtered(),count=list.length,pages=Math.max(1,Math.ceil(count/state.size));
  state.page=Math.min(state.page,pages);
  let start=(state.page-1)*state.size,visible=list.slice(start,start+state.size);
  $("grid").innerHTML="";
  $("empty").style.display=count?"none":"block";
  $("results").textContent=count?`Showing ${start+1}–${Math.min(start+state.size,count)} of ${count} reviews`:"No reviews match your filters";
  visible.forEach(r=>{
    let initials=r.name.split(/\s+/).slice(0,2).map(x=>x[0]).join("").toUpperCase();
    let card=document.createElement("article");card.className="review";
    card.innerHTML=`
      <div class="person">
        <div class="avatar">${safe(initials)}</div>
        <div class="person-info"><strong>${safe(r.name)}</strong><small>${new Date(r.date).toLocaleDateString()}</small></div>
        <button class="save ${saved.includes(r.id)?"saved":""}" data-save="${safe(r.id)}" title="Save review"><i class="fa-solid fa-heart"></i></button>
      </div>
      <div class="product">${safe(r.product)} · ${safe(r.category)}</div>
      <div class="rating">${"★".repeat(r.rating)}${"☆".repeat(5-r.rating)} <small>${r.rating}/5</small></div>
      <h3>${safe(r.title)}</h3><p>${safe(r.text)}</p>
      <div class="review-footer"><span class="sentiment ${r.rating>=4?"positive":"critical"}">${r.rating>=4?"Positive":r.rating===3?"Mixed":"Critical"}</span><span>${r.sample?"Sample review":"Community review"}</span></div>
      <div class="actions"><button class="action" data-help="${safe(r.id)}" ${votes.includes(r.id)?"disabled":""}><i class="fa-solid fa-thumbs-up"></i> ${votes.includes(r.id)?"Marked helpful":`Helpful (${r.helpful||0})`}</button><button class="action" data-share="${safe(r.id)}"><i class="fa-solid fa-share"></i> Share</button></div>`;
    $("grid").appendChild(card);
  });
  $("pages").innerHTML="";
  for(let i=1;i<=pages;i++){
    let b=document.createElement("button");b.className="page"+(i===state.page?" active":"");b.textContent=i;
    b.onclick=()=>{state.page=i;render()};$("pages").appendChild(b);
  }
  stats();
}
function setPills(selector,key,value){
  document.querySelectorAll(selector).forEach(b=>b.classList.toggle("active",b.dataset[key]===value));
}
function clearFilters(){
  state.search="";state.category="all";state.sentiment="all";state.rating="all";state.sort="newest";state.page=1;
  $("search").value="";$("category").value="all";$("sort").value="newest";
  setPills("[data-sentiment]","sentiment","all");setPills("[data-rating]","rating","all");render();
}
function openForm(){$("modal").classList.add("open");document.body.style.overflow="hidden"}
function closeForm(){$("modal").classList.remove("open");document.body.style.overflow="";$("form").reset();state.stars=0;ratingPicker()}
function ratingPicker(){
  document.querySelectorAll("[data-star]").forEach(b=>b.classList.toggle("selected",Number(b.dataset.star)<=state.stars));
  $("ratingHint").textContent=state.stars?state.stars+" out of 5 stars selected":"Select 1 to 5 stars.";
}
$("form").addEventListener("submit",e=>{
  e.preventDefault();
  if(!state.stars){notify("Please select a star rating.");return}
  let review={
    id:"user-"+Date.now(),name:$("name").value.trim(),product:$("product").value.trim(),
    category:$("reviewCategory").value,rating:state.stars,title:$("title").value.trim(),
    text:$("text").value.trim(),date:new Date().toISOString(),helpful:0
  };
  reviews.unshift(review);store();closeForm();clearFilters();notify("Your review has been added on this device.");
});
document.querySelectorAll("[data-star]").forEach(b=>b.onclick=()=>{state.stars=Number(b.dataset.star);ratingPicker()});
$("search").oninput=e=>{state.search=e.target.value;state.page=1;render()};
$("category").onchange=e=>{state.category=e.target.value;state.page=1;render()};
$("sort").onchange=e=>{state.sort=e.target.value;state.page=1;render()};
document.querySelectorAll("[data-sentiment]").forEach(b=>b.onclick=()=>{state.sentiment=b.dataset.sentiment;state.page=1;setPills("[data-sentiment]","sentiment",state.sentiment);render()});
document.querySelectorAll("[data-rating]").forEach(b=>b.onclick=()=>{state.rating=b.dataset.rating;state.page=1;setPills("[data-rating]","rating",state.rating);render()});
$("clear").onclick=clearFilters;
$("grid").addEventListener("click",async e=>{
  let help=e.target.closest("[data-help]"),save=e.target.closest("[data-save]"),share=e.target.closest("[data-share]");
  if(help){
    let r=reviews.find(x=>x.id===help.dataset.help);
    if(r&&!votes.includes(r.id)){r.helpful++;votes.push(r.id);localStorage.setItem(KEY+"_votes",JSON.stringify(votes));store();render();notify("Thanks for your feedback!")}
  }
  if(save){
    let id=save.dataset.save;saved=saved.includes(id)?saved.filter(x=>x!==id):[...saved,id];
    localStorage.setItem(KEY+"_saved",JSON.stringify(saved));render();notify("Your favourites have been updated.");
  }
  if(share){
    let r=reviews.find(x=>x.id===share.dataset.share);
    let text=`${r.title} — ${r.product}\n${r.rating}/5: ${r.text}`;
    try{
      if(navigator.share)await navigator.share({title:"Hello Reviews",text});
      else{await navigator.clipboard.writeText(text);notify("Review copied to clipboard.")}
    }catch(err){notify("Sharing cancelled or unavailable.")}
  }
});
$("theme").onclick=()=>{
  document.body.classList.toggle("dark");
  let dark=document.body.classList.contains("dark");
  localStorage.setItem(KEY+"_theme",dark?"dark":"light");
  $("theme").innerHTML=`<i class="fa-solid fa-${dark?"sun":"moon"}"></i>`;
};
if(localStorage.getItem(KEY+"_theme")==="dark"){
  document.body.classList.add("dark");$("theme").innerHTML='<i class="fa-solid fa-sun"></i>';
}
$("modal").addEventListener("click",e=>{if(e.target===$("modal"))closeForm()});
document.addEventListener("keydown",e=>{if(e.key==="Escape")closeForm()});
$("year").textContent=new Date().getFullYear();
ratingPicker();render();
</script>
</body>
</html>
