<?php include("layout/header.php"); ?>

<?php
$donations_query = mysqli_query($conn,"SELECT * FROM donations ORDER BY id DESC");
$donations = mysqli_fetch_all($donations_query, MYSQLI_ASSOC);
?>

<h1 class="text-3xl font-bold mb-6">Manage Donations</h1>

<div class="overflow-x-auto rounded-lg shadow-lg bg-white">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50 sticky top-0">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Donor</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach($donations as $row): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4"><?php echo $row['id']; ?></td>
                <td class="px-6 py-4">
                    <img src="../images/<?php echo $row['image']; ?>" class="w-16 h-16 object-cover rounded-lg">
                </td>
                <td class="px-6 py-4"><?php echo $row['title']; ?></td>
                <td class="px-6 py-4"><?php echo $row['category']; ?></td>
                <td class="px-6 py-4"><?php echo $row['donor_name']; ?></td>
                <td class="px-6 py-4 text-center space-x-2">
                    <!-- Only View and Delete -->
                    <button onclick='openDonationModal(<?php echo json_encode($row); ?>)' class="px-3 py-1 bg-blue-500 text-white rounded text-sm">View</button>
                    <a href="delete_donation.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this donation?');" class="px-3 py-1 bg-red-500 text-white rounded text-sm">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal for viewing donation details -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-2/3 lg:w-1/2 max-h-[90vh] overflow-y-auto p-6 relative">
        <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-500 text-2xl font-bold">&times;</button>
        <div id="modalContent"></div>
    </div>
</div>

<script>
function openDonationModal(data){
    let html = `<h2 class="text-xl font-bold mb-4">Donation Details</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <img src="../images/${data.image}" class="w-full h-64 object-cover rounded-lg">
            <div class="space-y-2">
                <p><strong>Title:</strong> ${data.title}</p>
                <p><strong>Category:</strong> ${data.category}</p>
                <p><strong>Donor:</strong> ${data.donor_name}</p>
            </div>
        </div>`;
    document.getElementById('modalContent').innerHTML = html;
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}

function closeModal(){
    document.getElementById('modal').classList.add('hidden');
    document.getElementById('modal').classList.remove('flex');
}
</script>

<?php include("layout/footer.php"); ?>