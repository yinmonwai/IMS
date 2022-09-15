// Commencement Date
document.querySelector("#yes").addEventListener("click", function(){
        document.querySelector("#ifyes").style.display = "block";
        $('#commencement').attr('required', 'true');
        $('#expectedCommencement').removeAttr('required');
        document.querySelector("#ifno").style.display = "none";
});

document.querySelector("#no").addEventListener("click", function(){
    document.querySelector("#ifno").style.display = "block";
    $('#expectedCommencement').attr('required', 'true');
    $('#commencement').removeAttr('required');
    document.querySelector("#ifyes").style.display = "none";
});


// Factory/Building(Please Select One)
function ShowCommencedDateForm(){
    var status = document.querySelector("#FactoryBuilding");
    if(status.value == "2")
    {
        document.querySelector("#ConstructionCommencedDate").style.display = "block";
    }else{
        document.querySelector("#ConstructionCommencedDate").style.display = "none";
    }
}

// Machinery(Please Select One)
function MachCommenceDate(){
    var status = document.querySelector("#Machinery");
    if(status.value == "2"){
        document.querySelector("#MachCommenceDate").style.display = "block";
    }else{
        document.querySelector("#MachCommenceDate").style.display = "none";
    }
}