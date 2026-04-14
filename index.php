<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>StudentPreloved Marketplace</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>
body{
  font-family:'Poppins',sans-serif;
  background:#F5F7F6;
}

.title{
  font-family:'Playfair Display',serif;
}

.card-hover{
  transition:all .3s ease;
  cursor:pointer;
}

.card-hover:hover{
  transform:translateY(-8px);
  box-shadow:0 25px 50px rgba(0,0,0,0.08);
}

.card-hover img{
  transition:transform .4s ease;
}

.card-hover:hover img{
  transform:scale(1.1);
}

/* Fade Animation */
.fade-in{
  opacity:0;
  transform:translateY(20px);
  animation:fadeUp .8s ease forwards;
}

@keyframes fadeUp{
  to{
    opacity:1;
    transform:translateY(0);
  }
}

a,button{
  transition:all .25s ease;
}

a:hover,button:hover{
  transform:translateY(-2px);
}
</style>
</head>

<body class="text-gray-800">

<!-- NAVBAR -->
<header class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-50">
  <div class="max-w-7xl mx-auto flex justify-between items-center p-5">
    
    <div class="title text-2xl text-[#6B8E7A] font-bold">Give&Gain</div>

    <div class="space-x-4 hidden md:flex">
      <a href="student_login.php?form=register" class="border border-[#6B8E7A] text-[#6B8E7A] px-5 py-2 rounded-lg font-medium">Register</a>
      <a href="student_login.php" class="bg-gradient-to-r from-[#6B8E7A] to-[#4f6f5e] text-white px-5 py-2 rounded-lg shadow-lg font-medium">Login</a>
    </div>

    <button id="menuBtn" class="md:hidden text-2xl">☰</button>
  </div>

  <!-- MOBILE MENU -->
  <div id="mobileMenu" class="hidden px-6 pb-4 md:hidden">
    <a href="student_login.php" class="block py-2 text-[#6B8E7A] font-semibold">Login</a>
    <a href="student_login.php?form=register" class="block py-2 text-[#6B8E7A] font-semibold">Register</a>
  </div>
</header>

<!-- HERO -->
<section class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-r from-[#EAF4EA] to-[#F5F7F6] px-6 text-center">

  <h1 class="title text-5xl md:text-6xl font-bold leading-tight mb-4 fade-in">
    Buy, Sell, Trade & Donate Easily  
    <span class="text-[#6B8E7A] block mt-2">Exclusive for UPSI Students</span>
  </h1>

  <div class="mt-3 inline-block bg-green-100 text-[#6B8E7A] px-4 py-1 rounded-full text-sm font-semibold fade-in" style="animation-delay:.2s;">
    Buy • Sell • Trade • Donate
  </div>

  <p class="mt-4 text-gray-600 text-lg max-w-2xl mx-auto leading-relaxed fade-in" style="animation-delay:.3s;">
    A campus marketplace where students can buy, sell, trade, or donate items — all in one trusted platform.
    Save money, reduce waste, and help your community.
  </p>

  <!-- CTA -->
  <div class="mt-8 flex flex-col md:flex-row gap-4 justify-center fade-in" style="animation-delay:.4s;">
    <a href="student_login.php" class="bg-gradient-to-r from-[#6B8E7A] to-[#4f6f5e] text-white px-7 py-3 rounded-lg shadow-lg font-semibold">
      Get Started
    </a>
    
  </div>

  <!-- TRUST -->
  <div class="mt-6 text-gray-500 text-sm fade-in" style="animation-delay:.5s;">
    Trusted by UPSI students • Safe & Campus Verified
  </div>

  <!-- HERO IMAGE -->
  <div class="mt-10 w-full max-w-lg mx-auto fade-in" style="animation-delay:.6s;">
    <img src="images/giveandgain.jpg" 
         class="rounded-2xl shadow-2xl hover:scale-105 transition duration-500">
  </div>

</section>

<!-- FEATURES -->
<section class="py-16 px-6 max-w-6xl mx-auto">

  <h2 class="text-3xl font-bold text-center text-[#6B8E7A] mb-10">
    What You Can Do
  </h2>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

    <div class="bg-white p-6 rounded-xl shadow card-hover text-center">
      <div class="text-4xl">💰</div>
      <h3 class="mt-3 text-xl font-semibold text-[#6B8E7A]">Sell Items</h3>
      <p class="mt-2 text-gray-600 text-sm">Turn unused items into cash easily within your campus.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow card-hover text-center">
      <div class="text-4xl">🔄</div>
      <h3 class="mt-3 text-xl font-semibold text-[#6B8E7A]">Trade Items</h3>
      <p class="mt-2 text-gray-600 text-sm">Exchange items with other students — no money needed.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow card-hover text-center">
      <div class="text-4xl">🎁</div>
      <h3 class="mt-3 text-xl font-semibold text-[#6B8E7A]">Donate</h3>
      <p class="mt-2 text-gray-600 text-sm">Give away items to students in need and reduce waste.</p>
    </div>

  </div>

</section>


<!-- FOOTER -->
<footer class="text-center text-gray-500 text-sm py-6">
  © 2026 Give&Gain • StudentPreloved Marketplace
</footer>

<script>
document.getElementById("menuBtn").onclick = function(){
  document.getElementById("mobileMenu").classList.toggle("hidden");
};
</script>

</body>
</html>