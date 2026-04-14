<!-- IMAGE MODAL -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-70 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg max-w-lg w-full relative">
        <span onclick="closeModal()" class="absolute top-2 right-3 cursor-pointer text-gray-600 material-icons">close</span>
        <div id="modalContent"></div>
    </div>
</div>

<script>
function openModal(html){
    document.getElementById('modalContent').innerHTML = html;
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}
function closeModal(){
    document.getElementById('modal').classList.remove('flex');
    document.getElementById('modal').classList.add('hidden');
}

function viewItem(id, type){
    fetch('ajax_view_item.php?id='+id+'&type='+type)
    .then(res => res.text())
    .then(html => openModal(html));
}

function confirmDelete(url){
    if(confirm("Are you sure?")){
        window.location.href=url;
    }
}

function toggleProfile(){
document.getElementById("profileMenu").classList.toggle("hidden");
}

document.addEventListener("click", function(e){
let menu = document.getElementById("profileMenu");
if(!e.target.closest(".relative")){
menu.classList.add("hidden");
}
});
</script>
</body>
</html>