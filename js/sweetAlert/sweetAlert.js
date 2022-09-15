$(document).ready(function () {
    $("#approve").on("click", function (e) {
        e.preventDefault();
        var urlToRedirect = e.currentTarget.getAttribute('href'); 
        console.log(urlToRedirect);
        swal({
            title: "Are you sure?",
            text: "Approve ပေးမှာသေချာပါသလား ?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            closeOnConfirm: false
        }, function(isConfirm){
            if (isConfirm)  window.location.href=urlToRedirect;
        });
      });
});