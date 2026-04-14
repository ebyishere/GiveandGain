<?php
include("../config/config.php");

$offset = intval($_GET['offset'] ?? 0);
$categoryFilter = $_GET['category'] ?? "";
$search = $_GET['search'] ?? "";

if($categoryFilter){
    $query = "SELECT * FROM items 
              WHERE status='available' 
              AND category='$categoryFilter'
              ORDER BY created_at DESC
              LIMIT $offset,10";
} elseif($search){
    $query = "SELECT * FROM items 
              WHERE status='available' 
              AND (title LIKE '%$search%' OR category LIKE '%$search%')
              ORDER BY created_at DESC
              LIMIT $offset,10";
} else {
    $query = "SELECT * FROM items 
              WHERE status='available' 
              ORDER BY created_at DESC
              LIMIT $offset,10";
}

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
    ?>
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
    <?php
}