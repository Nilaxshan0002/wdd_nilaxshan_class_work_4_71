<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <label for="">Enter Vehicle ID</label>
        <input type="text" id="vid"> 
        <input type="button" id="searchBtn" value="Search" > <br />
        <hr />
    </div>

    <div id="display_area" style="width:600px; border:1px solid gray;min-height:200px;background-color:lightyellow;">
    <h3 id="myhead">Search Results::.</h3>
    </div>

    <script>
     function searchRecord(){
         //alert("hello");
         let text = document.getElementById("myhead");
        text.innerText = "hi";
     }

     document.getElementById("searchBtn").addEventListener("click", function () {
        const vidValue = document.getElementById("vid").value;
        getVehicle(vidValue);
    });


//ajax code start here
var xmlhttp

function getVehicle(vid){
    xmlhttp = GetXmlHttpObject();
    if (xmlhttp == null){
        alert ("Your browser does not support AJAX!");
        return;
    }

    var url = "get_vehicle.php";
    url = url + "?vid="+vid;
    url = url + "&sid="+Math.random();
    xmlhttp.onreadystatechange=stateChanged;
    xmlhttp.open("post",url,true);
    xmlhttp.send(null);
}

function stateChanged(){
    if (xmlhttp.readyState == 4)	  {
        document.getElementById("display_area").innerHTML=xmlhttp.responseText;
    }
}

function GetXmlHttpObject(){
    if (window.XMLHttpRequest){
        // code for IE7+, Firefox, Chrome, Opera, Safari
        return new XMLHttpRequest();
    }

    if (window.ActiveXObject){
        // code for IE6, IE5
        return new ActiveXObject("Microsoft.XMLHTTP");
    }
        return null;
}

//ajax code ends here  



    </script>



</body>
</html>