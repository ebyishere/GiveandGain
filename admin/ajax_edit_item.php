<?php
include("../config/config.php");
$id=intval($_GET['id'] ?? 0);
$res=mysqli_query($conn,"SELECT * FROM items WHERE id=$id");
$item=mysqli_fetch_assoc($res);
?>

<h3 class="text-xl font-semibold mb-4">Edit Item</h3>
<form action="update_item.php" method="POST" enctype="multipart/form-data" class="space-y-4">
<input type="hidden" name="id" value="<?php echo $item['id']; ?>">
<div>
<label class="block mb-1">Title</label>
<input type="text" name="title" value="<?php echo $item['title'];?>" class="border p-2 w-full rounded">
</div>
<div>
<label class="block mb-1">Category</label>
<input type="text" name="category" value="<?php echo $item['category'];?>" class="border p-2 w-full rounded">
</div>
<div>
<label class="block mb-1">Price (RM)</label>
<input type="number" name="price" value="<?php echo $item['price'];?>" class="border p-2 w-full rounded">
</div>
<div>
<label class="block mb-1">Description</label>
<textarea name="description" class="border p-2 w-full rounded"><?php echo $item['description'];?></textarea>
</div>
<div>
<label class="block mb-1">Image</label>
<input type="file" name="image" accept="image/*" onchange="previewEditImage(event)">
<img id="editImagePreview" src="../images/<?php echo $item['image'];?>" class="w-32 h-32 mt-2 object-cover rounded">
</div>
<div class="flex justify-end gap-4">
<button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
<button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Save</button>
</div>
</form>

<script>
function previewEditImage(event){
  document.getElementById('editImagePreview').src=URL.createObjectURL(event.target.files[0]);
}
</script>