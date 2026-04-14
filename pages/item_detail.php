<?php
session_start();
include("../config/config.php");

if(!isset($_GET['id'])){
    header("Location: homepage.php");
    exit();
}

$id=$_GET['id'];

$item=mysqli_query($conn,"
SELECT items.*, users.name, users.email, users.phone
FROM items
JOIN users ON items.user_id = users.id
WHERE items.id='$id'
");

$row=mysqli_fetch_assoc($item);

if(!$row){
    echo "Item not found";
    exit();
}

$related=mysqli_query($conn,"
SELECT * FROM items 
WHERE category='".$row['category']."' 
AND id!='$id'
LIMIT 4
");
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $row['title']; ?></title>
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

        .card{
            background:white;
            border-radius:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        }

        .product-card{
            transition: all 0.3s ease;
        }

        .product-card:hover{
            transform:translateY(-6px) scale(1.02);
            box-shadow:0 15px 25px rgba(0,0,0,0.15);
        }

        .main-btn{
            background:#6B8E7A;
            transition:0.3s;
        }

        .main-btn:hover{
            background:#587564;
        }
    </style>
</head>
<body>

<?php include("../components/navbar.php"); ?>

<!-- HERO TITLE -->
<div class="max-w-7xl mx-auto px-6 pt-8">
    <div class="bg-[#6B8E7A] rounded-3xl p-8 text-white shadow-lg">
        <h1 class="title text-4xl mb-2">Marketplace Item Details</h1>
        <p class="opacity-90">View full item information, seller details, and related listings.</p>
    </div>
</div>

<!-- PRODUCT SECTION -->
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid md:grid-cols-2 gap-10">

        <!-- IMAGE -->
        <div class="card p-6">
            <img src="../images/<?php echo $row['image']; ?>" class="rounded-2xl w-full object-cover">
        </div>

        <!-- PRODUCT INFO -->
        <div class="card p-8">

            <p class="text-sm text-gray-500 mb-2">
                <?php echo $row['category']; ?>
            </p>

            <h1 class="title text-4xl mb-4 text-gray-800">
                <?php echo $row['title']; ?>
            </h1>

            <p class="text-[#6B8E7A] text-3xl font-semibold mb-6">
                RM <?php echo $row['price']; ?>
            </p>

            <!-- DESCRIPTION -->
            <div class="border-t pt-6 mb-6">
                <h3 class="font-semibold mb-3 text-lg">Description</h3>
                <p class="text-gray-600 leading-relaxed">
                    <?php
                    if(isset($row['description'])){
                        echo $row['description'];
                    }else{
                        echo "No description provided.";
                    }
                    ?>
                </p>
            </div>

            <!-- SELLER INFO -->
            <div class="bg-slate-50 p-5 rounded-2xl mb-6">
                <p class="text-sm text-gray-500 mb-1">Seller</p>
                <p class="font-semibold text-lg">
                    <a href="seller_profile.php?id=<?php echo $row['user_id']; ?>" 
                       class="text-[#6B8E7A] hover:underline">
                        <?php echo $row['name']; ?>
                    </a>
                </p>
            </div>

            <!-- ACTION BUTTONS -->
            <a href="https://wa.me/<?php echo $row['phone']; ?>?text=Hi%20I%20am%20interested%20in%20your%20item%20<?php echo urlencode($row['title']); ?>"
               class="block text-center w-full main-btn text-white py-3 rounded-xl shadow mb-3">
                Contact Seller on WhatsApp
            </a>

            <a href="trade_request.php?item_id=<?php echo $row['id']; ?>"
               class="block text-center w-full main-btn text-white py-3 rounded-xl shadow">
                Request Trade
            </a>

            <!-- REVIEW -->
            <div class="mt-10 border-t pt-6">
                <h3 class="font-semibold mb-4 text-lg">Leave a Review</h3>

                <form action="submit_review.php" method="POST">
                    <input type="hidden" name="seller_id" value="<?php echo $row['user_id']; ?>">
                    <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">

                    <select name="rating" required class="border p-3 rounded-xl w-full mb-3">
                        <option value="">Select Rating</option>
                        <option value="5">⭐⭐⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="1">⭐</option>
                    </select>

                    <textarea name="comment"
                              placeholder="Write your review..."
                              class="border p-3 rounded-xl w-full mb-3"
                              rows="4"></textarea>

                    <button class="main-btn text-white px-6 py-3 rounded-xl">
                        Submit Review
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- RELATED ITEMS -->
<div class="max-w-7xl mx-auto px-6 pb-20">
    <div class="flex justify-between items-center mb-8">
        <h2 class="title text-3xl">You May Also Like</h2>
        <span class="text-sm text-gray-500">Similar category items</span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <?php while($r=mysqli_fetch_assoc($related)){ ?>
        <a href="item_detail.php?id=<?php echo $r['id']; ?>">
            <div class="bg-white rounded-2xl shadow overflow-hidden product-card">
                <img src="../images/<?php echo $r['image']; ?>" class="h-40 w-full object-cover">

                <div class="p-4">
                    <p class="text-xs text-gray-500">
                        <?php echo $r['category']; ?>
                    </p>

                    <p class="text-[#6B8E7A] font-semibold text-lg">
                        RM <?php echo $r['price']; ?>
                    </p>

                    <?php if(isset($r['trade_available']) && $r['trade_available']==1){ ?>
                        <p class="inline-block bg-blue-100 text-blue-700 text-sm px-3 py-1 rounded mb-2">
                            Available for Trade
                        </p>
                    <?php } ?>

                    <p class="text-sm text-gray-700">
                        <?php echo $r['title']; ?>
                    </p>
                </div>
            </div>
        </a>
        <?php } ?>
    </div>
</div>

<?php include("../components/footer.php"); ?>

</body>
</html>