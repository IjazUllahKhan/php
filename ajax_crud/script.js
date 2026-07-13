$(document).ready(function(){

function loadData(page=1, search=''){
    $.post("fetch.php", {page, search}, function(data){
        $("#table-data").html(data);
    });
}
loadData();

// ADD
$("#saveUser").click(function(){
    let name = $("#name").val();
    let email = $("#email").val();

    if(name=="" || email==""){
        alert("Required fields!");
        return;
    }

    $.post("insert.php", {
        name,
        email,
        phone: $("#phone").val(),
        position: $("#position").val()
    }, function(){
        $("#addModal").modal('hide');
        loadData();
        $("input").val('');
    });
});

// OPEN EDIT MODAL
$(document).on("click",".editBtn", function(){
    $("#edit_id").val($(this).data("id"));
    $("#edit_name").val($(this).data("name"));
    $("#edit_email").val($(this).data("email"));
    $("#edit_phone").val($(this).data("phone"));
    $("#edit_position").val($(this).data("position"));

    $("#editModal").modal("show");
});

// UPDATE
$("#updateUser").click(function(){
    $.post("update.php", {
        id: $("#edit_id").val(),
        name: $("#edit_name").val(),
        email: $("#edit_email").val(),
        phone: $("#edit_phone").val(),
        position: $("#edit_position").val()
    }, function(){
        $("#editModal").modal('hide');
        loadData();
    });
});

// DELETE
$(document).on("click",".deleteBtn", function(){
    if(confirm("Delete user?")){
        $.post("delete.php", {id: $(this).data("id")}, function(){
            loadData();
        });
    }
});

// SEARCH
$("#search").keyup(function(){
    loadData(1, $(this).val());
});

// PAGINATION
$(document).on("click",".page-link", function(e){
    e.preventDefault();
    loadData($(this).data("page"), $("#search").val());
});

});