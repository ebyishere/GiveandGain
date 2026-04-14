<?php 
session_start();
include("../config/config.php");

/* SEARCH & CATEGORY FILTER */
$search = $_GET['search'] ?? "";
$categoryFilter = $_GET['category'] ?? "";

/* BUILD QUERY */
if($categoryFilter){
    $query = "SELECT * FROM items 
              WHERE status='available' 
              AND category='$categoryFilter'
              ORDER BY created_at DESC";
} elseif($search){
    $query = "SELECT * FROM items 
              WHERE status='available' 
              AND (title LIKE '%$search%' OR category LIKE '%$search%')
              ORDER BY created_at DESC";
} else {
    $query = "SELECT * FROM items 
              WHERE status='available' 
              ORDER BY created_at DESC";
}

// Fetch first 10 items
$latestLimited = mysqli_query($conn, $query . " LIMIT 10");

// Count total items
$totalLatest = mysqli_fetch_assoc(mysqli_query($conn, str_replace("*", "COUNT(*) as total", $query)))['total'];

/* TOP SELLERS */
$topSellers = mysqli_query($conn,"
    SELECT users.id, users.name, COUNT(items.id) AS total_items
    FROM users
    JOIN items ON items.user_id = users.id
    GROUP BY users.id
    ORDER BY total_items DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>GIVE&GAIN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#F5F7F6;
        }

        .title{
            font-family:'Playfair Display',serif;
        }

        .product-card{
            transition: all 0.3s ease;
        }

        .product-card:hover{
            transform:translateY(-6px) scale(1.02);
            box-shadow:0 15px 25px rgba(0,0,0,0.15);
        }

        /* CATEGORY PILLS */
        .category-pill{
            transition: all 0.3s ease;
        }

        .category-pill:hover{
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<?php include("../components/navbar.php"); ?>

<!-- HERO -->
<div class="max-w-7xl mx-auto px-6 pt-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 relative rounded-2xl overflow-hidden h-[360px]">
            <img id="bannerSlide" src="../images/shopping.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center px-10">
                <div class="text-white">
                    <h1 class="title text-4xl mb-4">Student Preloved Marketplace</h1>
                    <p class="opacity-90 mb-6">Buy, sell and donate items with students around you.</p>
                    <a href="profile.php" class="bg-[#6B8E7A] px-6 py-3 rounded-lg font-medium hover:bg-[#587564]">Start Selling</a>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6">
            <div class="bg-[#6B8E7A] rounded-2xl p-6 text-white flex-1">
                <h3 class="text-xl font-semibold mb-2">Donate Items</h3>
                <p class="text-sm opacity-90 mb-4">Help other students with items you no longer use.</p>
                <a href="donation.php" class="bg-white text-[#6B8E7A] px-4 py-2 rounded-lg">Donate Now</a>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow flex-1">
                <h3 class="text-lg font-semibold mb-2">Trade Your Item</h3>
                <p class="text-sm text-gray-600 mb-4">Trade for something that you want.</p>
                <a href="#category" class="bg-[#6B8E7A] text-white px-4 py-2 rounded-lg">Trade Item</a>
            </div>
        </div>
    </div>
</div>

<!-- ✅ NEW MARKETPLACE CATEGORY PILLS -->
<div id="category" class="max-w-7xl mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-4">
        <h2 class="title text-2xl">Browse Categories</h2>
        <a href="homepage.php" class="text-[#6B8E7A] font-medium hover:underline">View All</a>
    </div>

    <div class="flex gap-4 overflow-x-auto pb-2">
        <?php
        $categories = [
            "Clothing" => "👕",
            "Books" => "📚",
            "Sports" => "⚽",
            "Electronics" => "💻",
            "Furniture" => "🪑",
            "Others" => "🛍️"
        ];

        foreach($categories as $name=>$icon){

            $active = ($categoryFilter==$name)
                ? "bg-[#6B8E7A] text-white"
                : "bg-white text-gray-700";

            $countQuery = mysqli_query($conn,"
                SELECT COUNT(*) as total 
                FROM items 
                WHERE status='available' 
                AND category='$name'
            ");
            $count = mysqli_fetch_assoc($countQuery)['total'];

            echo '
            <a href="homepage.php?category='.$name.'" class="category-pill flex-shrink-0">
                <div class="px-5 py-3 rounded-full shadow-sm '.$active.' hover:shadow-md flex items-center gap-2">
                    <span class="text-lg">'.$icon.'</span>
                    <span class="font-medium">'.$name.'</span>
                    <span class="text-xs opacity-70">('.$count.')</span>
                </div>
            </a>';
        }
        ?>
    </div>
</div>

<!-- LATEST ITEMS -->
<div id="itemsSection" class="max-w-7xl mx-auto px-6 pb-20">
    <h2 class="title text-2xl mb-6">Latest Listings</h2>

    <div id="latestItems" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
        <?php while($row=mysqli_fetch_assoc($latestLimited)){ ?>
        <a href="item_detail.php?id=<?php echo $row['id']; ?>">
            <div class="bg-white rounded-xl shadow overflow-hidden product-card">
                <img src="../images/<?php echo $row['image']; ?>" class="h-44 w-full object-cover">
                <div class="p-4">
                    <p class="text-xs text-gray-500"><?php echo $row['category']; ?></p>

                    <?php if(!empty($row['trade_available']) && $row['trade_available']==1){ ?>
                        <span class="inline-block bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded mb-1">
                            Available for Trade
                        </span>
                    <?php } ?>

                    <p class="text-[#6B8E7A] font-semibold text-lg">RM <?php echo $row['price']; ?></p>
                    <p class="text-sm text-gray-700"><?php echo $row['title']; ?></p>
                </div>
            </div>
        </a>
        <?php } ?>
    </div>

    <?php if($totalLatest > 10){ ?>
        <div class="mt-6 text-center">
            <button id="loadMoreBtn" data-offset="10" class="bg-[#6B8E7A] text-white px-6 py-3 rounded-lg hover:bg-[#587564]">
                Load More
            </button>
        </div>
    <?php } ?>
</div>

<!-- TOP SELLERS -->
<div id="topseller" class="max-w-7xl mx-auto px-6 pb-20">
    <h2 class="title text-2xl mb-6">Top Sellers</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <?php while($seller=mysqli_fetch_assoc($topSellers)){ ?>
        <a href="seller_profile.php?id=<?php echo $seller['id']; ?>">
            <div class="bg-white p-6 rounded-xl shadow text-center hover:shadow-xl transition">
                <div class="w-16 h-16 bg-[#6B8E7A] text-white flex items-center justify-center rounded-full text-xl font-semibold mx-auto mb-4">
                    <?php echo strtoupper(substr($seller['name'],0,1)); ?>
                </div>
                <p class="font-semibold text-gray-800"><?php echo $seller['name']; ?></p>
                <p class="text-sm text-gray-500"><?php echo $seller['total_items']; ?> listings</p>
            </div>
        </a>
        <?php } ?>
    </div>
</div>

<?php include("../components/footer.php"); ?>

<script>
/* HERO SLIDER */
const banners = ["../images/shopping.jpg","../images/donation.png","../images/trade.png"];
let bannerIndex = 0;

setInterval(()=>{
    bannerIndex = (bannerIndex + 1) % banners.length;
    document.getElementById("bannerSlide").src = banners[bannerIndex];
},4000);

/* LOAD MORE */
$('#loadMoreBtn').click(function(){
    let btn = $(this);
    let offset = parseInt(btn.attr('data-offset'));

    $.ajax({
        url: 'load_more.php',
        type: 'GET',
        data: {
            offset: offset,
            category: '<?php echo $categoryFilter; ?>',
            search: '<?php echo $search; ?>'
        },
        success: function(data){
            if(data.trim() != ''){
                $('#latestItems').append(data);
                offset += 10;
                btn.attr('data-offset', offset);
            } else {
                btn.remove();
            }
        }
    });
});
</script>

</body>
</html>