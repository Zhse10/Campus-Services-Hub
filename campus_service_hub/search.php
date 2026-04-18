<?php include 'header.php'; ?>

<h2 class="mb-4">Search Services</h2>

<input type="text" id="search" class="form-control" placeholder="Type to search services...">

<div id="result" class="mt-3"></div>

<script>
document.getElementById("search").addEventListener("keyup",function(){
fetch("ajax_search.php?q="+this.value)
.then(res=>res.text())
.then(data=>document.getElementById("result").innerHTML=data);
});
</script>

<?php include 'footer.php'; ?>