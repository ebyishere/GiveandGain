<?php 
session_start();
include("../config/config.php");

if(!isset($_GET['id'])){
    header("Location: homepage.php");
    exit();
}

$user_id=$_GET['id'];

/* GET SELLER RATING */
$rating_query=mysqli_query($conn,"
    SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews
    FROM reviews
    WHERE seller_id='$user_id'
");
$rating_data=mysqli_fetch_assoc($rating_query);
$avg_rating=round($rating_data['avg_rating'],1);
$total_reviews=$rating_data['total_reviews'];

/* GET SELLER INFO */
$seller=mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$seller_data=mysqli_fetch_assoc($seller);

/* GET SELLER ITEMS */
$items=mysqli_query($conn,"
    SELECT * FROM items
    WHERE user_id='$user_id'
    AND status='available'
    ORDER BY created_at DESC
");

/* GET SELLER REVIEWS */
$reviews=mysqli_query($conn,"
    SELECT r.*, u.name AS reviewer_name
    FROM reviews r
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.seller_id='$user_id'
    ORDER BY r.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $seller_data['name']; ?> - Seller Profile</title>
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
.review-card{
    background:white;
    border-radius:18px;
    padding:20px;
    box-shadow:0 6px 16px rgba(0,0,0,0.06);
}
.review-card + .review-card{
    margin-top:14px;
}
</style>
</head>
<body>

<?php include("../components/navbar.php"); ?>

<!-- HERO -->
<div class="max-w-6xl mx-auto px-6 pt-8">
    <div class="bg-[#6B8E7A] rounded-3xl p-8 text-white shadow-lg">
        <h1 class="title text-4xl mb-2">Seller Profile</h1>
        <p class="opacity-90">View seller information, listed items, and customer reviews.</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-6 py-12">

    <!-- SELLER INFO -->
    <div class="card p-8 mb-12">
        <div class="flex flex-col md:flex-row justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 bg-[#6B8E7A] text-white flex items-center justify-center rounded-full text-3xl font-semibold">
                    <?php echo strtoupper(substr($seller_data['name'],0,1)); ?>
                </div>

                <div>
                    <h1 class="title text-3xl text-gray-800">
                        <?php echo $seller_data['name']; ?>
                    </h1>

                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-yellow-500 text-lg">⭐</span>
                        <span class="font-semibold">
                            <?php echo $avg_rating ? $avg_rating : "No rating"; ?>
                        </span>
                        <span class="text-gray-500 text-sm">
                            (<?php echo $total_reviews; ?> reviews)
                        </span>
                    </div>
                </div>
            </div>

            <div class="text-sm text-gray-600 space-y-2">
                <p>Email: <?php echo $seller_data['email']; ?></p>
                <?php if(isset($seller_data['phone'])){ ?>
                <p>Phone: <?php echo $seller_data['phone']; ?></p>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- SELLER ITEMS -->
    <div class="flex justify-between items-center mb-8">
        <h2 class="title text-3xl">Items by this Seller</h2>
        <span class="text-sm text-gray-500">Marketplace listings</span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-14">
        <?php while($row=mysqli_fetch_assoc($items)){ ?>
        <a href="item_detail.php?id=<?php echo $row['id']; ?>">
            <div class="bg-white rounded-2xl shadow overflow-hidden product-card">
                <img src="../images/<?php echo $row['image']; ?>" class="h-44 w-full object-cover">

                <div class="p-4">
                    <p class="text-xs text-gray-500">
                        <?php echo $row['category']; ?>
                    </p>

                    <p class="text-[#6B8E7A] font-semibold text-lg">
                        RM <?php echo $row['price']; ?>
                    </p>

                    <p class="text-sm text-gray-700">
                        <?php echo $row['title']; ?>
                    </p>
                </div>
            </div>
        </a>
        <?php } ?>
    </div>

    <!-- SELLER REVIEWS -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="title text-3xl">Customer Reviews</h2>
        <span class="text-sm text-gray-500">Buyer feedback</span>
    </div>

    <?php if(mysqli_num_rows($reviews) > 0): ?>
        <?php while($review = mysqli_fetch_assoc($reviews)): ?>
        <div class="review-card">
            <div class="flex items-center justify-between mb-2">
                <span class="font-semibold text-gray-800">
                    <?php echo $review['reviewer_name'] ?? "Anonymous"; ?>
                </span>
                <span class="text-yellow-500 font-medium">
                    ⭐ <?php echo $review['rating']; ?>
                </span>
            </div>

            <p class="text-gray-700 mb-2">
                <?php echo $review['comment']; ?>
            </p>

            <p class="text-gray-400 text-sm">
                <?php echo date("d M Y", strtotime($review['created_at'])); ?>
            </p>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card p-6 text-center text-gray-500">
            No reviews yet for this seller.
        </div>
    <?php endif; ?>

</div>

<?php include("../components/footer.php"); ?>

</body>
</html>