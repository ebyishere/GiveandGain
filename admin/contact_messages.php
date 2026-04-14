<?php include("layout/header.php"); ?>

<?php
$messages = mysqli_query($conn,"
SELECT * FROM contact_messages
ORDER BY is_read ASC, created_at DESC
");
?>

<h1 class="text-2xl font-semibold mb-6">Inbox</h1>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full text-left">
<thead class="bg-gray-100">
<tr>
    <th class="p-4">Status</th>
    <th>Name</th>
    <th>Subject</th>
    <th>Date</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php while($msg=mysqli_fetch_assoc($messages)){ ?>

<tr class="border-b <?php echo $msg['is_read'] ? '' : 'bg-yellow-50'; ?>">
    
    <td class="p-4">
<?php if($msg['is_read'] == 0){ ?>
    <span class="flex items-center gap-1 text-red-500 font-medium">
        ● Unread
    </span>
<?php }else{ ?>
    <span class="flex items-center gap-1 text-green-600 font-medium">
        ✓ Read
    </span>
<?php } ?>
</td>

    <td><?php echo $msg['name']; ?></td>
    <td><?php echo $msg['subject']; ?></td>
    <td><?php echo date("d M Y", strtotime($msg['created_at'])); ?></td>

    <td class="flex gap-3 p-4">

        <!-- VIEW -->
        <a href="contact_view.php?id=<?php echo $msg['id']; ?>" 
        class="text-blue-600">View</a>

        <!-- DELETE -->
        <a href="contact_delete.php?id=<?php echo $msg['id']; ?>" 
        class="text-red-500"
        onclick="return confirm('Delete this message?')">
        Delete
        </a>

    </td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

<?php include("layout/footer.php"); ?>