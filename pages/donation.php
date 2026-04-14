<?php
session_start();
include("../config/config.php");

/* ADD DONATION */
if(isset($_POST['donate'])){

    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $donor = $_POST['donor'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"../images/".$image);

    mysqli_query($conn,"INSERT INTO donations(title,category,description,image,donor_name)
    VALUES('$title','$category','$description','$image','$donor')");

    header("Location: donation.php");
}

/* GET DONATION ITEMS */
$donations = mysqli_query($conn,"SELECT * FROM donations ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Center</title>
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

        .product-card{
            transition: all 0.3s ease;
        }

        .product-card:hover{
            transform:translateY(-6px) scale(1.02);
            box-shadow:0 15px 25px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<?php include("../components/navbar.php"); ?>

<!-- HERO SECTION -->
<div class="max-w-7xl mx-auto px-6 pt-8">
    <div class="bg-[#6B8E7A] rounded-3xl p-10 text-white shadow-lg">
        <h1 class="title text-4xl mb-4">Student Donation Center</h1>
        <p class="text-lg opacity-90 max-w-2xl">
            Give your unused items a second life and help fellow students who need them.
            Share books, furniture, electronics, clothing, and more for free.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-12">

    <!-- DONATION FORM -->
    <div class="bg-white p-8 rounded-2xl shadow mb-16">
        <div class="flex justify-between items-center mb-6">
            <h2 class="title text-2xl">Donate an Item</h2>
            <span class="text-sm text-gray-500">Help students in need 💚</span>
        </div>

        <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <input 
                name="title"
                placeholder="Item Title"
                class="border border-gray-200 p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#6B8E7A]">

            <select name="category" class="border border-gray-200 p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#6B8E7A]">
                <option>Clothing</option>
                <option>Books</option>
                <option>Electronics</option>
                <option>Furniture</option>
                <option>Sports</option>
                <option>Others</option>
            </select>

            <input 
                name="donor"
                placeholder="Your Name"
                class="border border-gray-200 p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#6B8E7A]">

            <input 
                type="file"
                name="image"
                class="border border-gray-200 p-3 rounded-xl">

            <textarea 
                name="description"
                placeholder="Item Description"
                rows="4"
                class="border border-gray-200 p-3 rounded-xl md:col-span-2 focus:outline-none focus:ring-2 focus:ring-[#6B8E7A]"></textarea>

            <button 
                name="donate"
                class="bg-[#6B8E7A] text-white py-3 rounded-xl hover:bg-[#587564] font-medium md:col-span-2 transition">
                Submit Donation
            </button>

        </form>
    </div>

    <!-- DONATED ITEMS -->
    <div class="flex justify-between items-center mb-8">
        <h2 class="title text-3xl">Available Donations</h2>
        <span class="text-sm text-gray-500">Free items from students</span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">

        <?php while($row=mysqli_fetch_assoc($donations)){ ?>

        <div class="bg-white rounded-2xl shadow overflow-hidden product-card">

            <img src="../images/<?php echo $row['image']; ?>" class="h-44 w-full object-cover">

            <div class="p-4">
                <p class="text-xs text-gray-500 mb-1">
                    <?php echo $row['category']; ?>
                </p>

                <p class="text-[#6B8E7A] font-semibold text-lg">
                    FREE
                </p>

                <p class="text-sm text-gray-700 mb-2">
                    <?php echo $row['title']; ?>
                </p>

                <p class="text-xs text-gray-400">
                    Donated by <?php echo $row['donor_name']; ?>
                </p>
            </div>

        </div>

        <?php } ?>

    </div>
</div>

<?php include("../components/footer.php"); ?>

</body>
</html>