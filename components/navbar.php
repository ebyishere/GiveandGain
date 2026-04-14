<?php
$user = $_SESSION['user_name'] ?? "User";
$user_id = $_SESSION['user_id'] ?? 0;

// Get unread notifications count
$notif_count = 0;
if($user_id){
    $count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM notifications WHERE user_id='$user_id' AND is_read=0");
    $notif_count = mysqli_fetch_assoc($count_query)['total'];
}
?>

<nav id="navbar" class="bg-white/90 backdrop-blur border-b sticky top-0 z-50 transition">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        
        <!-- LOGO -->
        <a href="../pages/homepage.php" class="text-2xl font-bold text-[#6B8E7A] tracking-wide">
            GIVE&GAIN
        </a>
        
        <!-- NAV LINKS (DESKTOP) -->
        <div class="hidden md:flex items-center gap-6">
            <a href="../pages/homepage.php" class="text-gray-700 font-medium hover:text-[#6B8E7A] transition">Home</a>
            
            <div class="relative group">

                <!-- BUTTON -->
                <button class="text-gray-700 font-medium hover:text-[#6B8E7A] transition">
                    Categories
                </button>

                <!-- 🔥 HOVER DROPDOWN (FIXED) -->
                <div class="absolute left-0 top-full pt-2 w-52 z-50
                            opacity-0 invisible group-hover:opacity-100 group-hover:visible
                            transition duration-200">

                    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

                        <a href="../pages/homepage.php?category=Books" class="block px-4 py-2 hover:bg-gray-100">📚 Books</a>
                        <a href="../pages/homepage.php?category=Electronics" class="block px-4 py-2 hover:bg-gray-100">💻 Electronics</a>
                        <a href="../pages/homepage.php?category=Clothes" class="block px-4 py-2 hover:bg-gray-100">👕 Clothes</a>
                        <a href="../pages/homepage.php?category=Furniture" class="block px-4 py-2 hover:bg-gray-100">🪑 Furniture</a>
                        <a href="../pages/homepage.php?category=Others" class="block px-4 py-2 hover:bg-gray-100">📦 Others</a>

                    </div>
                </div>

            </div>

            <a href="../pages/donation.php" class="text-gray-700 font-medium hover:text-[#6B8E7A] transition">Donate</a>
            <a href="../pages/homepage.php?#topseller" class="text-gray-700 font-medium hover:text-[#6B8E7A] transition">TopSeller</a>
        </div>
        
        <!-- SEARCH BAR -->
        <form action="../pages/homepage.php" method="GET" class="hidden md:flex bg-gray-100 rounded-lg overflow-hidden w-full max-w-md mx-8">
            <input 
                type="text"
                name="search"
                placeholder="Search items..."
                value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"
                class="flex-1 px-4 py-2 bg-transparent outline-none text-gray-700">
            <button class="bg-[#6B8E7A] text-white px-6 hover:bg-[#587564]">
                Search
            </button>
        </form>
        
        <!-- USER PROFILE + NOTIFICATIONS -->
        <div class="flex items-center gap-4">
            <!-- Notification Bell -->
            <a href="../pages/notifications.php" class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14V11a6 6 0 10-12 0v3c0 .386-.149.735-.395 1.01L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <?php if($notif_count > 0): ?>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">
                        <?php echo $notif_count; ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Profile -->
            <a href="../pages/profile.php" 
               class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-gray-100 transition">
                <div class="w-9 h-9 bg-[#6B8E7A] text-white flex items-center justify-center rounded-full font-semibold shadow">
                    <?php echo strtoupper(substr($user,0,1)); ?>
                </div>
                <span class="font-medium text-gray-700">
                    <?php echo $user; ?>
                </span>
            </a>
        </div>

        <!-- MOBILE MENU BUTTON -->
        <div class="md:hidden flex items-center">
            <button id="mobileMenuButton" class="text-gray-700 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div id="mobileMenu" class="hidden md:hidden px-6 pb-4 flex flex-col gap-3">
        <a href="../pages/homepage.php" class="text-gray-700 font-medium">Home</a>

        <!-- 🔥 MOBILE CATEGORY DROPDOWN -->
        <div>
            <button id="mobileCategoryBtn" class="w-full text-left text-gray-700 font-medium">
                Categories ▼
            </button>

            <div id="mobileCategoryMenu" class="hidden flex flex-col ml-4 mt-2 gap-2">
                <a href="../pages/homepage.php?category=Books">📚 Books</a>
                <a href="../pages/homepage.php?category=Electronics">💻 Electronics</a>
                <a href="../pages/homepage.php?category=Clothes">👕 Clothes</a>
                <a href="../pages/homepage.php?category=Furniture">🪑 Furniture</a>
                <a href="../pages/homepage.php?category=Others">📦 Others</a>
            </div>
        </div>

        <a href="../pages/donation.php" class="text-gray-700 font-medium">Donate</a>
        
    </div>
</nav>

<script>
// NAVBAR SHADOW ON SCROLL
window.addEventListener("scroll", function(){
    let nav = document.getElementById("navbar");
    if(window.scrollY > 10){
        nav.classList.add("shadow-md");
    }else{
        nav.classList.remove("shadow-md");
    }
});

// MOBILE MENU TOGGLE
const mobileButton = document.getElementById("mobileMenuButton");
const mobileMenu = document.getElementById("mobileMenu");

mobileButton.addEventListener("click", ()=>{
    mobileMenu.classList.toggle("hidden");
});

// 🔥 MOBILE CATEGORY DROPDOWN
const mobileCategoryBtn = document.getElementById("mobileCategoryBtn");
const mobileCategoryMenu = document.getElementById("mobileCategoryMenu");

mobileCategoryBtn.addEventListener("click", () => {
    mobileCategoryMenu.classList.toggle("hidden");
});
</script>