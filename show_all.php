<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MM's Bag</title>
    <script src="jquery-3.7.1.js"></script>
</head>
<body>
    <h1>Customers ของเราทั้งหมด</h1>
    <div id="data"></div>
    <div id="table">

    </div>


    <a href='index.php'>กลับ</a>


<script>
    $(document).ready(loadTable);

    function loadTable()
    {
        $("#table").load("show_all_customer_table.php", function(responseTxt, statusTxt, xhr){
        if(statusTxt == "success")
            console.log("External content loaded successfully!");
        if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
        });
    }

    function confirmDelete(id)
    {
        let r = confirm("คุณจะลบ id: " + id + " จริงๆเหรอ");
        if (r == true)
        {
            // window.open(`delete_customer.php?id=${id}`,"_self");
            // AJAX
           $("#data").load("delete_customer.php?id=" + id, function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success")
                loadTable();
            if(statusTxt == "error")
                alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
    }
</script>
</body>
</html>